<?php
require_once __DIR__ . '/conexion.php';
$conn = conectar();

$productos = [];
$stmt = $conn->prepare('SELECT p.id, p.nombre, p.descripcion, p.precio, p.imagen, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id WHERE p.destacado = 1 AND p.estado = "Activo" ORDER BY p.id DESC LIMIT 6');
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $productos[] = $row;
}

include __DIR__ . '/includes/header.php';
?>

<section class="hero-section">
    <div class="container hero-content text-center text-lg-start">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge badge-custom mb-3">BBQ • Delivery • Eventos</span>
                <h1>La esquina donde el sabor se vuelve tradición</h1>
                <p>Descubre nuestras alitas BBQ, hamburguesas, acompañamientos y promociones exclusivas. ¡Todo preparado con ingredientes frescos y mucho sabor!</p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="menu.php" class="btn btn-primary-custom">Ver menú</a>
                    <a href="promociones.php" class="btn btn-secondary-custom">Promociones</a>
                </div>
            </div>
            <div class="col-lg-5 mt-5 mt-lg-0">
                <div id="weatherContainer"></div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Nuestra historia</h2>
            <p class="section-subtitle">Desde el primer día, hemos buscado crear una experiencia única para los amantes del sabor.</p>
        </div>
        <div class="row align-items-center">
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1559339352-11d035aa65de?auto=format&fit=crop&w=900&q=80" alt="Restaurante" class="rounded-4 shadow">
            </div>
            <div class="col-lg-6">
                <p>En <strong>La Esquina de las Alitas</strong> combinamos recetas caseras, técnicas modernas de cocina BBQ y una atmósfera juvenil para que cada visita sea memorable.</p>
                <p>Nos especializamos en alitas con distintos niveles de picante, acompañamientos irresistibles y un servicio rápido para que disfrutes de tu comida favorita en cualquier momento.</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-dark">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Productos destacados</h2>
        </div>
        <div class="row g-4">
            <?php foreach ($productos as $producto): ?>
            <div class="col-md-6 col-lg-4">
                <div class="product-card h-100">
                    <img src="<?= $producto['imagen'] ?>" alt="<?= $producto['nombre'] ?>">
                    <div class="card-body-custom">
                        <span class="badge badge-custom mb-2"><?= $producto['categoria'] ?></span>
                        <h5><?= $producto['nombre'] ?></h5>
                        <p><?= $producto['descripcion'] ?></p>
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>$<?= number_format($producto['precio'], 2) ?></strong>
                            <button class="btn btn-warning btn-sm" data-action="add-to-cart" data-id="<?= $producto['id'] ?>">Agregar</button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="promo-banner text-center">
            <h3>15% de descuento en alitas de miércoles a viernes</h3>
            <p>Usa el código BBQ15 al realizar tu pedido.</p>
            <a href="promociones.php" class="btn btn-light">Ver promociones</a>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Recetas inspiradas</h2>
            <p class="section-subtitle">Explora recetas y sabores que combinan con nuestra cocina.</p>
        </div>
        <div id="recipesContainer" class="row g-4"></div>
    </div>
</section>

<section>
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Opiniones</h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card-custom p-4">
                    <p>“Las alitas están increíbles y el servicio es super rápido. ¡Mi lugar favorito!”</p>
                    <h6 class="text-warning">- Andrea C.</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom p-4">
                    <p>“La salsa BBQ es una joya y la presentación de los platos es espectacular.”</p>
                    <h6 class="text-warning">- Luis P.</h6>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card-custom p-4">
                    <p>“Perfecto para salir con amigos, el ambiente es moderno y muy acogedor.”</p>
                    <h6 class="text-warning">- Karla M.</h6>
                </div>
            </div>
        </div>
    </div>
</section>

<section>
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-lg-6">
                <h2 class="section-title">Ubicación</h2>
                <p><i class="fas fa-map-marker-alt"></i> Av. 9 de Octubre y Calle Loja, Guayaquil</p>
                <p><i class="fas fa-clock"></i> Lunes a Domingo: 11:00 - 23:00</p>
                <iframe src="https://www.google.com/maps?q=Av.%209%20de%20Octubre%20y%20Calle%20Loja,%20Guayaquil&z=16&output=embed"
                        class="w-100 rounded-4"
                        height="320"
                        style="border:0;"
                        allowfullscreen
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Ubicación de La Esquina de las Alitas"></iframe>
            </div>
            <div class="col-lg-6">
                <div class="card-custom p-4">
                    <h4>Contáctanos</h4>
                    <form action="php/procesar_contacto.php" method="post" data-validate="true">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="nombre" placeholder="Tu nombre" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" name="email" placeholder="Tu correo" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" name="telefono" placeholder="Tu teléfono">
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" name="mensaje" rows="4" placeholder="Tu mensaje" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100">Enviar mensaje</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
