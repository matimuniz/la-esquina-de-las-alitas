<?php
require_once __DIR__ . '/../conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php');
}

$email = sanitize($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    $_SESSION['mensaje'] = 'Correo y contraseña son obligatorios.';
    redirect('login.php');
}

$conn = conectar();
$stmt = $conn->prepare('SELECT id, nombre, apellido, email, password, rol FROM usuarios WHERE email = ? AND estado = "Activo"');
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $usuario = $result->fetch_assoc();

    if (password_verify($password, $usuario['password']) || $password === $usuario['password']) {
        $_SESSION['usuario_id'] = (int)$usuario['id'];
        $_SESSION['nombre'] = $usuario['nombre'];
        $_SESSION['rol'] = $usuario['rol'];
        $_SESSION['mensaje'] = 'Bienvenido(a) ' . $usuario['nombre'];
        redirect('index.php');
    }
}

$_SESSION['mensaje'] = 'Credenciales incorrectas.';
redirect('login.php');
