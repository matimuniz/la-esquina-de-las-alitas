<?php include __DIR__ . '/includes/header.php'; ?>
<link rel="stylesheet" href="css/login.css">

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-5">
                <div class="auth-card">
                    <h3 class="text-center mb-4">Iniciar sesión</h3>
                    <form action="php/procesar_login.php" method="post" data-validate="true">
                        <div class="mb-3">
                            <label class="form-label">Correo electrónico</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100">Entrar</button>
                    </form>
                    <p class="mt-3 text-center">
                        ¿No tienes cuenta? <a href="registro.php">Regístrate</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
