<?php
require_once __DIR__ . '/conexion.php';
$conn = conectar();

$categorias = [];
$stmt = $conn->prepare('SELECT id, nombre FROM categorias WHERE estado = "Activo" ORDER BY nombre');
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $categorias[] = $row;
}

$productos = [];
$stmt = $conn->prepare('SELECT p.id, p.nombre, p.descripcion, p.precio, p.imagen, p.categoria_id, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id WHERE p.estado = "Activo" ORDER BY p.nombre');
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $productos[] = $row;
}

include __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="section-title">Nuestro menú</h2>
            <p class="section-subtitle">Explora nuestra selección de alitas, hamburguesas, acompañamientos y bebidas.</p>
        </div>
        <div class="menu-filters mb-4 text-center">
            <button class="active" data-category-filter="all">Todos</button>
            <?php foreach ($categorias as $categoria): ?>
                <button data-category-filter="<?= $categoria['id'] ?>"><?= $categoria['nombre'] ?></button>
            <?php endforeach; ?>
        </div>
        <div class="mb-4 text-center">
            <input type="text" id="searchInput" class="form-control w-50 mx-auto" placeholder="Buscar producto...">
        </div>
        <div class="row g-4">
            <?php foreach ($productos as $producto): ?>
            <div class="col-md-6 col-lg-4" data-product-card data-category="<?= $producto['categoria_id'] ?>" data-name="<?= strtolower($producto['nombre']) ?>">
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

<?php include __DIR__ . '/includes/footer.php'; ?>
