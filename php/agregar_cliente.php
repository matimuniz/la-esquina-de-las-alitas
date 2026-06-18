<?php
require_once __DIR__ . '/../conexion.php';

if (!isAdmin()) {
    redirect('index.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('panel_admin.php');
}

$nombre = sanitize($_POST['nombre'] ?? '');
$apellido = sanitize($_POST['apellido'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$telefono = sanitize($_POST['telefono'] ?? '');
$direccion = sanitize($_POST['direccion'] ?? '');

if ($nombre === '' || $apellido === '' || $email === '') {
    $_SESSION['mensaje'] = 'Datos inválidos.';
    redirect('panel_admin.php');
}

$conn = conectar();
$hash = password_hash('cliente123', PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO usuarios (nombre, apellido, email, password, rol, telefono, direccion) VALUES (?, ?, ?, ?, "Cliente", ?, ?)');
$stmt->bind_param('ssssss', $nombre, $apellido, $email, $hash, $telefono, $direccion);
$stmt->execute();
$usuario_id = $stmt->insert_id;

$stmt = $conn->prepare('INSERT INTO clientes (usuario_id, nombre, apellido, email, telefono, direccion) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->bind_param('isssss', $usuario_id, $nombre, $apellido, $email, $telefono, $direccion);
$stmt->execute();

$_SESSION['mensaje'] = 'Cliente agregado correctamente.';
redirect('panel_admin.php');
