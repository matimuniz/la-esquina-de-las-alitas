<?php
require_once __DIR__ . '/../conexion.php';

if (!isAdmin()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('panel_admin.php');
}

$id = (int)($_POST['id'] ?? 0);
$nombre = sanitize($_POST['nombre'] ?? '');
$descripcion = sanitize($_POST['descripcion'] ?? '');
$precio = (float)($_POST['precio'] ?? 0);
$categoria_id = (int)($_POST['categoria_id'] ?? 0);
$stock = (int)($_POST['stock'] ?? 0);
$imagen = sanitize($_POST['imagen'] ?? 'img/productos/default.jpg');

if ($id <= 0 || $nombre === '' || $categoria_id <= 0 || $precio <= 0) {
    $_SESSION['mensaje'] = 'Datos inválidos.';
    redirect('panel_admin.php');
}

$conn = conectar();
$stmt = $conn->prepare('UPDATE productos SET categoria_id = ?, nombre = ?, descripcion = ?, precio = ?, imagen = ?, stock = ? WHERE id = ?');
$stmt->bind_param('issdsii', $categoria_id, $nombre, $descripcion, $precio, $imagen, $stock, $id);
$stmt->execute();

$_SESSION['mensaje'] = 'Producto actualizado correctamente.';
redirect('panel_admin.php');
