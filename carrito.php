<?php
require_once __DIR__ . '/conexion.php';

if (isset($_GET['remove']) && is_numeric($_GET['remove'])) {
    $removeId = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$removeId])) {
        unset($_SESSION['cart'][$removeId]);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update']) && is_array($_POST['cantidad'])) {
    foreach ($_POST['cantidad'] as $id => $qty) {
        $id = (int)$id;
        $qty = max(1, (int)$qty);
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['cantidad'] = $qty;
        }
    }
}

if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    $cartItems = [];
} else {
    $cartItems = $_SESSION['cart'];
}

$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += (float)$item['precio'] * (int)$item['cantidad'];
}
$iva = round($subtotal * 0.12, 2);
$total = round($subtotal + $iva, 2);

include __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <h2 class="section-title">Carrito de compras</h2>
        <?php if (empty($cartItems)): ?>
            <div class="alert alert-warning">Tu carrito está vacío.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-dark table-striped align-middle">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Cantidad</th>
                            <th>Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cartItems as $id => $item): ?>
                        <tr>
                            <td>
                                <img src="<?= $item['imagen'] ?>" alt="" width="60" class="me-2 rounded">
                                <?= $item['nombre'] ?>
                            </td>
                            <td>$<?= number_format($item['precio'], 2) ?></td>
                            <td>
                                <form action="carrito.php" method="post" class="d-flex gap-2">
                                    <input type="hidden" name="update" value="1">
                                    <input type="number" name="cantidad[<?= $id ?>]" class="form-control form-control-sm" value="<?= $item['cantidad'] ?>" min="1">
                                    <button type="submit" class="btn btn-sm btn-warning">Actualizar</button>
                                </form>
                            </td>
                            <td>$<?= number_format($item['precio'] * $item['cantidad'], 2) ?></td>
                            <td><a href="carrito.php?remove=<?= $id ?>" class="btn btn-sm btn-danger">Eliminar</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="row justify-content-end mt-4">
                <div class="col-md-5">
                    <div class="card-custom p-4">
                        <h5>Resumen</h5>
                        <p>Subtotal: <span class="float-end">$<?= number_format($subtotal, 2) ?></span></p>
                        <p>IVA 12%: <span class="float-end">$<?= number_format($iva, 2) ?></span></p>
                        <h4>Total: <span class="float-end">$<?= number_format($total, 2) ?></span></h4>
                        <form action="php/guardar_pedido.php" method="post">
                            <div class="mb-3">
                                <label>Dirección de entrega</label>
                                <textarea name="direccion" class="form-control" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label>Método de pago</label>
                                <select name="metodo_pago" class="form-select">
                                    <option>Efectivo</option>
                                    <option>Transferencia</option>
                                    <option>Tarjeta</option>
                                </select>
                            </div>
                            <button class="btn btn-primary-custom w-100">Confirmar compra</button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
