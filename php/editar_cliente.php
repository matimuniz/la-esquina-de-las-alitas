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
$apellido = sanitize($_POST['apellido'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$telefono = sanitize($_POST['telefono'] ?? '');
$direccion = sanitize($_POST['direccion'] ?? '');

if ($id <= 0 || $nombre === '' || $apellido === '' || $email === '') {
    $_SESSION['mensaje'] = 'Datos inválidos.';
    redirect('panel_admin.php');
}

$conn = conectar();
$stmt = $conn->prepare('UPDATE clientes SET nombre = ?, apellido = ?, email = ?, telefono = ?, direccion = ? WHERE id = ?');
$stmt->bind_param('sssssi', $nombre, $apellido, $email, $telefono, $direccion, $id);
$stmt->execute();

$stmt = $conn->prepare('UPDATE usuarios SET nombre = ?, apellido = ?, email = ?, telefono = ?, direccion = ? WHERE id = (SELECT usuario_id FROM clientes WHERE id = ?)');
$stmt->bind_param('sssssi', $nombre, $apellido, $email, $telefono, $direccion, $id);
$stmt->execute();

$_SESSION['mensaje'] = 'Cliente actualizado correctamente.';
redirect('panel_admin.php');
