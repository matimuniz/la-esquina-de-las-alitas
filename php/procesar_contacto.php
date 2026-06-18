<?php
require_once __DIR__ . '/../conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('contacto.php');
}

$nombre = sanitize($_POST['nombre'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$telefono = sanitize($_POST['telefono'] ?? '');
$mensaje = sanitize($_POST['mensaje'] ?? '');

if ($nombre === '' || $email === '' || $mensaje === '') {
    $_SESSION['mensaje'] = 'Completa los campos obligatorios.';
    redirect('contacto.php');
}

$conn = conectar();
$stmt = $conn->prepare('INSERT INTO contactos (nombre, email, telefono, mensaje) VALUES (?, ?, ?, ?)');
$stmt->bind_param('ssss', $nombre, $email, $telefono, $mensaje);
$stmt->execute();

$_SESSION['mensaje'] = 'Mensaje enviado correctamente. Nos contactaremos pronto.';
redirect('contacto.php');
