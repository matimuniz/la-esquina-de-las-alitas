<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json');

if (!isLoggedIn()) {
    echo json_encode([
        'success' => false,
        'message' => 'No hay sesión activa'
    ]);
    exit;
}

echo json_encode([
    'success' => true,
    'user' => [
        'id' => (int)$_SESSION['usuario_id'],
        'nombre' => $_SESSION['nombre'] ?? '',
        'rol' => $_SESSION['rol'] ?? ''
    ]
]);
