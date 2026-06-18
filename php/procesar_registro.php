<?php
require_once __DIR__ . '/../conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('registro.php');
}

$nombre = sanitize($_POST['nombre'] ?? '');
$apellido = sanitize($_POST['apellido'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$telefono = sanitize($_POST['telefono'] ?? '');
$direccion = sanitize($_POST['direccion'] ?? '');

if ($nombre === '' || $apellido === '' || $email === '' || $password === '') {
    $_SESSION['mensaje'] = 'Todos los campos obligatorios deben completarse.';
    redirect('registro.php');
}

$conn = conectar();
$stmt = $conn->prepare('SELECT id FROM usuarios WHERE email = ?');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['mensaje'] = 'Este correo ya está registrado.';
    redirect('registro.php');
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$rol = 'Cliente';
$stmt = $conn->prepare('INSERT INTO usuarios (nombre, apellido, email, password, rol, telefono, direccion) VALUES (?, ?, ?, ?, ?, ?, ?)');
$stmt->bind_param('sssssss', $nombre, $apellido, $email, $hash, $rol, $telefono, $direccion);
$stmt->execute();
$usuarioId = $stmt->insert_id;

$stmt = $conn->prepare('INSERT INTO clientes (usuario_id, nombre, apellido, email, telefono, direccion) VALUES (?, ?, ?, ?, ?, ?)');
$stmt->bind_param('isssss', $usuarioId, $nombre, $apellido, $email, $telefono, $direccion);
$stmt->execute();

$_SESSION['mensaje'] = 'Registro realizado correctamente. Ahora puedes iniciar sesión.';
redirect('login.php');
