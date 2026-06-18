<?php
require_once __DIR__ . '/conexion.php';
if (!isAdmin()) {
    redirect('index.php');
}

$conn = conectar();

$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM productos');
$stmt->execute();
$totalProductos = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM clientes');
$stmt->execute();
$totalClientes = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare('SELECT COUNT(*) AS total FROM pedidos WHERE estado != "Entregado"');
$stmt->execute();
$totalPedidos = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare('SELECT COALESCE(SUM(total),0) AS total FROM ventas');
$stmt->execute();
$totalVentas = $stmt->get_result()->fetch_assoc()['total'];

$stmt = $conn->prepare('SELECT * FROM categorias WHERE estado = "Activo" ORDER BY nombre');
$stmt->execute();
$categorias = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt = $conn->prepare('SELECT p.*, c.nombre AS categoria FROM productos p JOIN categorias c ON p.categoria_id = c.id ORDER BY p.id DESC');
$stmt->execute();
$productos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt = $conn->prepare('SELECT * FROM clientes ORDER BY id DESC');
$stmt->execute();
$clientes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt = $conn->prepare('SELECT * FROM pedidos ORDER BY id DESC LIMIT 10');
$stmt->execute();
$pedidos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="css/admin.css">

<section class="py-5">
    <div class="container-fluid">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="admin-card stat-card">
                    <h6>Productos</h6>
                    <h2><?= $totalProductos ?></h2>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="admin-card stat-card">
                    <h6>Clientes</h6>
                    <h2><?= $totalClientes ?></h2>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="admin-card stat-card">
                    <h6>Pedidos activos</h6>
                    <h2><?= $totalPedidos ?></h2>
                </div>
            </div>
            <div class="col-lg-3">
                <div class="admin-card stat-card">
                    <h6>Ventas</h6>
                    <h2>$<?= number_format($totalVentas, 2) ?></h2>
                </div>
            </div>
        </div>

        <div class="row g-4 mt-2">
            <div class="col-lg-6">
                <div class="admin-card">
                    <h4>Agregar producto</h4>
                    <form action="php/agregar_producto.php" method="post">
                        <input type="hidden" name="admin_add" value="1">
                        <div class="mb-3">
                            <input type="text" name="nombre" class="form-control" placeholder="Nombre del producto" required>
                        </div>
                        <div class="mb-3">
                            <textarea name="descripcion" class="form-control" placeholder="Descripción"></textarea>
                        </div>
                        <div class="row g-2">
                            <div class="col-md-4">
                                <input type="number" step="0.01" name="precio" class="form-control" placeholder="Precio" required>
                            </div>
                            <div class="col-md-4">
                                <input type="number" name="stock" class="form-control" placeholder="Stock" required>
                            </div>
                            <div class="col-md-4">
                                <select name="categoria_id" class="form-select" required>
                                    <?php foreach ($categorias as $categoria): ?>
                                        <option value="<?= $categoria['id'] ?>"><?= $categoria['nombre'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <button class="btn btn-warning mt-3">Guardar producto</button>
                    </form>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="admin-card">
                    <h4>Agregar cliente</h4>
                    <form action="php/agregar_cliente.php" method="post">
                        <div class="row g-2">
                            <div class="col-md-6"><input type="text" name="nombre" class="form-control" placeholder="Nombre" required></div>
                            <div class="col-md-6"><input type="text" name="apellido" class="form-control" placeholder="Apellido" required></div>
                            <div class="col-md-12"><input type="email" name="email" class="form-control" placeholder="Correo" required></div>
                            <div class="col-md-6"><input type="text" name="telefono" class="form-control" placeholder="Teléfono"></div>
                            <div class="col-md-6"><input type="text" name="direccion" class="form-control" placeholder="Dirección"></div>
                        </div>
                        <button class="btn btn-warning mt-3">Guardar cliente</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="admin-card mt-4">
            <h4>Gestión de productos</h4>
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td><?= $producto['id'] ?></td>
                            <td><?= $producto['nombre'] ?></td>
                            <td><?= $producto['categoria'] ?></td>
                            <td>$<?= number_format($producto['precio'], 2) ?></td>
                            <td><?= $producto['stock'] ?></td>
                            <td>
                                <a href="php/eliminar_producto.php?id=<?= $producto['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card mt-4">
            <h4>Gestión de clientes</h4>
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr><th>ID</th><th>Nombre</th><th>Email</th><th>Teléfono</th><th>Acciones</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td><?= $cliente['id'] ?></td>
                            <td><?= $cliente['nombre'] ?> <?= $cliente['apellido'] ?></td>
                            <td><?= $cliente['email'] ?></td>
                            <td><?= $cliente['telefono'] ?></td>
                            <td>
                                <a href="php/eliminar_cliente.php?id=<?= $cliente['id'] ?>" class="btn btn-sm btn-danger">Eliminar</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="admin-card mt-4">
            <h4>Pedidos recientes</h4>
            <div class="table-responsive">
                <table class="table table-dark table-striped">
                    <thead>
                        <tr><th>ID</th><th>Usuario</th><th>Total</th><th>Estado</th><th>Fecha</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pedidos as $pedido): ?>
                        <tr>
                            <td><?= $pedido['id'] ?></td>
                            <td><?= $pedido['usuario_id'] ?></td>
                            <td>$<?= number_format($pedido['total'], 2) ?></td>
                            <td><?= $pedido['estado'] ?></td>
                            <td><?= $pedido['fecha'] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
