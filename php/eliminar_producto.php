<?php
require_once __DIR__ . '/../conexion.php';

if (!isAdmin()) {
    redirect('index.php');
}

if (!isset($_GET['id'])) {
    redirect('panel_admin.php');
}

$id = (int)$_GET['id'];
$conn = conectar();
$stmt = $conn->prepare('DELETE FROM productos WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();

$_SESSION['mensaje'] = 'Producto eliminado correctamente.';
redirect('panel_admin.php');
