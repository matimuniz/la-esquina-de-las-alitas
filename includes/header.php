<?php
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../conexion.php';

$conn = conectar();
$cartCount = 0;
if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int)($item['cantidad'] ?? 0);
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= SITE_NAME ?> - Restaurante BBQ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/responsive.css">
</head>
<body>
<header class="main-header">
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <span>La Esquina de las Alitas</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link" href="nosotros.php">Nosotros</a></li>
                    <li class="nav-item"><a class="nav-link" href="menu.php">Menú</a></li>
                    <li class="nav-item"><a class="nav-link" href="promociones.php">Promociones</a></li>
                    <li class="nav-item"><a class="nav-link" href="contacto.php">Contacto</a></li>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <?php if (isLoggedIn()): ?>
                        <a href="pedidos.php" class="btn btn-outline-light btn-sm">Mis pedidos</a>
                        <a href="perfil.php" class="btn btn-outline-light btn-sm">Perfil</a>
                        <?php if (isAdmin()): ?>
                            <a href="panel_admin.php" class="btn btn-warning btn-sm">Admin</a>
                        <?php endif; ?>
                        <a href="logout.php" class="btn btn-danger btn-sm">Salir</a>
                    <?php else: ?>
                        <a href="login.php" class="btn btn-outline-light btn-sm">Iniciar sesión</a>
                        <a href="registro.php" class="btn btn-warning btn-sm">Registrarse</a>
                    <?php endif; ?>
                    <a href="carrito.php" class="cart-btn">
                        <i class="fa-solid fa-shopping-bag"></i>
                        <span><?= $cartCount ?></span>
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>
