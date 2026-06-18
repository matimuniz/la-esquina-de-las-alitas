<?php
require_once __DIR__ . '/conexion.php';
if (!isset($_GET['id'])) {
    redirect('index.php');
}

$id = (int)$_GET['id'];
$conn = conectar();
$stmt = $conn->prepare('SELECT p.*, u.nombre AS cliente_nombre, u.apellido AS cliente_apellido, u.email AS cliente_email FROM pedidos p JOIN usuarios u ON p.usuario_id = u.id WHERE p.id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$pedido = $result->fetch_assoc();

if (!$pedido) {
    redirect('index.php');
}

$stmt = $conn->prepare('SELECT dp.*, pr.nombre AS producto FROM detalle_pedidos dp JOIN productos pr ON dp.producto_id = pr.id WHERE dp.pedido_id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$detalle = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="card-custom p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3>Factura #<?= $pedido['id'] ?></h3>
                    <p class="mb-0">Fecha: <?= formattedDate($pedido['fecha']) ?></p>
                </div>
                <span class="badge bg-warning text-dark"><?= $pedido['estado'] ?></span>
            </div>
            <div class="row mb-4">
                <div class="col-md-6">
                    <h5>Cliente</h5>
                    <p><?= $pedido['cliente_nombre'] ?> <?= $pedido['cliente_apellido'] ?><br><?= $pedido['cliente_email'] ?></p>
                </div>
                <div class="col-md-6 text-md-end">
                    <h5>Dirección</h5>
                    <p><?= $pedido['direccion_entrega'] ?></p>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-dark">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($detalle as $item): ?>
                        <tr>
                            <td><?= $item['producto'] ?></td>
                            <td><?= $item['cantidad'] ?></td>
                            <td>$<?= number_format($item['precio_unitario'], 2) ?></td>
                            <td>$<?= number_format($item['subtotal'], 2) ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="text-end mt-3">
                <p>Subtotal: $<?= number_format($pedido['subtotal'], 2) ?></p>
                <p>IVA: $<?= number_format($pedido['iva'], 2) ?></p>
                <h4>Total: $<?= number_format($pedido['total'], 2) ?></h4>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
