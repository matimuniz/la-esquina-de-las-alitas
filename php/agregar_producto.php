<?php
require_once __DIR__ . '/../conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
    exit;
}

if (isset($_POST['admin_add'])) {
    $nombre = sanitize($_POST['nombre'] ?? '');
    $descripcion = sanitize($_POST['descripcion'] ?? '');
    $precio = (float)($_POST['precio'] ?? 0);
    $categoria_id = (int)($_POST['categoria_id'] ?? 0);
    $stock = (int)($_POST['stock'] ?? 0);
    $imagen = sanitize($_POST['imagen'] ?? 'img/productos/default.jpg');

    if ($nombre === '' || $categoria_id <= 0 || $precio <= 0) {
        $_SESSION['mensaje'] = 'Completa los campos obligatorios.';
        redirect('panel_admin.php');
    }

    $conn = conectar();
    $stmt = $conn->prepare('INSERT INTO productos (categoria_id, nombre, descripcion, precio, imagen, stock, estado) VALUES (?, ?, ?, ?, ?, ?, "Activo")');
    $stmt->bind_param('issdsi', $categoria_id, $nombre, $descripcion, $precio, $imagen, $stock);
    $stmt->execute();

    $_SESSION['mensaje'] = 'Producto agregado correctamente.';
    redirect('panel_admin.php');
}

$id = (int)($_POST['id'] ?? 0);
$cantidad = max(1, (int)($_POST['cantidad'] ?? 1));

if ($id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Producto inválido.']);
    exit;
}

$conn = conectar();
$stmt = $conn->prepare('SELECT id, nombre, precio, imagen FROM productos WHERE id = ? AND estado = "Activo"');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Producto no disponible.']);
    exit;
}

$producto = $result->fetch_assoc();
if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['cantidad'] += $cantidad;
} else {
    $_SESSION['cart'][$id] = [
        'id' => (int)$producto['id'],
        'nombre' => $producto['nombre'],
        'precio' => (float)$producto['precio'],
        'imagen' => $producto['imagen'],
        'cantidad' => $cantidad
    ];
}

echo json_encode(['success' => true, 'message' => $producto['nombre'] . ' agregado al carrito.']);
