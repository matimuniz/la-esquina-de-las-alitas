<?php
require_once __DIR__ . '/conexion.php';
if (!isLoggedIn()) {
    redirect('login.php');
}

$conn = conectar();
$stmt = $conn->prepare('SELECT id, nombre, apellido, email, telefono, direccion FROM usuarios WHERE id = ?');
$stmt->bind_param('i', $_SESSION['usuario_id']);
$stmt->execute();
$result = $stmt->get_result();
$usuario = $result->fetch_assoc();

include __DIR__ . '/includes/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="card-custom p-4 text-center">
                    <h4><?= $usuario['nombre'] ?> <?= $usuario['apellido'] ?></h4>
                    <p><?= $usuario['email'] ?></p>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card-custom p-4">
                    <h4>Información personal</h4>
                    <form>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre</label>
                                <input class="form-control" value="<?= $usuario['nombre'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Apellido</label>
                                <input class="form-control" value="<?= $usuario['apellido'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Correo</label>
                                <input class="form-control" value="<?= $usuario['email'] ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Teléfono</label>
                                <input class="form-control" value="<?= $usuario['telefono'] ?>">
                            </div>
                            <div class="col-md-12">
                                <label class="form-label">Dirección</label>
                                <input class="form-control" value="<?= $usuario['direccion'] ?>">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
