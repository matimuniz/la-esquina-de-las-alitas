<?php
require_once __DIR__ . '/../conexion.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('carrito.php');
}

$conn = conectar();

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    $_SESSION['mensaje'] = 'Tu carrito está vacío.';
    redirect('carrito.php');
}

$usuario_id = (int)$_SESSION['usuario_id'];
$direccion_entrega = sanitize($_POST['direccion'] ?? '');
$metodo_pago = sanitize($_POST['metodo_pago'] ?? 'Efectivo');

$stmt = $conn->prepare('SELECT id FROM clientes WHERE usuario_id = ?');
$stmt->bind_param('i', $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$cliente = $result->fetch_assoc();
$cliente_id = $cliente['id'] ?? null;

$subtotal = 0;
foreach ($_SESSION['cart'] as $item) {
    $subtotal += (float)$item['precio'] * (int)$item['cantidad'];
}
$iva = round($subtotal * 0.12, 2);
$total = round($subtotal + $iva, 2);

$conn->begin_transaction();

$stmt = $conn->prepare('INSERT INTO pedidos (usuario_id, cliente_id, subtotal, iva, total, metodo_pago, direccion_entrega) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->bind_param('iiddsss', $usuario_id, $cliente_id, $subtotal, $iva, $total, $metodo_pago, $direccion_entrega);
$stmt->execute();
$pedido_id = $stmt->insert_id;

foreach ($_SESSION['cart'] as $item) {
    $producto_id = (int)$item['id'];
    $cantidad = (int)$item['cantidad'];
    $precio_unitario = (float)$item['precio'];
    $detalle_subtotal = round($precio_unitario * $cantidad, 2);

    $stmt = $conn->prepare('INSERT INTO detalle_pedidos (pedido_id, producto_id, cantidad, precio_unitario, subtotal) VALUES (?, ?, ?, ?, ?)');
    $stmt->bind_param('iiidd', $pedido_id, $producto_id, $cantidad, $precio_unitario, $detalle_subtotal);
    $stmt->execute();
}

$numero_factura = 'FAC-' . date('Ymd') . '-' . str_pad((string)$pedido_id, 4, '0', STR_PAD_LEFT);
$stmt = $conn->prepare('INSERT INTO facturas (pedido_id, numero_factura, subtotal, iva, total) VALUES (?, ?, ?, ?, ?)');
$stmt->bind_param('isddd', $pedido_id, $numero_factura, $subtotal, $iva, $total);
$stmt->execute();
$factura_id = $stmt->insert_id;

$stmt = $conn->prepare('INSERT INTO ventas (pedido_id, total) VALUES (?, ?)');
$stmt->bind_param('id', $pedido_id, $total);
$stmt->execute();

$stmt = $conn->prepare('INSERT INTO pagos (pedido_id, factura_id, monto, metodo, estado) VALUES (?, ?, ?, ?, "Pagado")');
$stmt->bind_param('iids', $pedido_id, $factura_id, $total, $metodo_pago);
$stmt->execute();

$conn->commit();

unset($_SESSION['cart']);
$_SESSION['mensaje'] = 'Pedido realizado con éxito.';
redirect('factura.php?id=' . $pedido_id);
