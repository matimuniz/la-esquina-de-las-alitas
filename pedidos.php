<?php
require_once __DIR__ . '/conexion.php';
if (!isLoggedIn()) {
    redirect('login.php');
}

$conn = conectar();
$usuario_id = (int)$_SESSION['usuario_id'];

$stmt = $conn->prepare('SELECT p.id, p.fecha, p.total, p.estado FROM pedidos p WHERE p.usuario_id = ? ORDER BY p.fecha DESC');
$stmt->bind_param('i', $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$pedidos = $result->fetch_all(MYSQLI_ASSOC);

include __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title">Mis pedidos</h2>
        <div class="table-responsive">
            <table class="table table-dark table-striped">
                <thead>
                    <tr>
                        <th># Pedido</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Estado</th>
                        <th>Factura</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($pedidos as $pedido): ?>
                    <tr>
                        <td><?= $pedido['id'] ?></td>
                        <td><?= formattedDate($pedido['fecha']) ?></td>
                        <td>$<?= number_format($pedido['total'], 2) ?></td>
                        <td><?= $pedido['estado'] ?></td>
                        <td><a href="factura.php?id=<?= $pedido['id'] ?>" class="btn btn-sm btn-warning">Ver</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
