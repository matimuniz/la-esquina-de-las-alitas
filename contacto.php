<?php include __DIR__ . '/includes/header.php'; ?>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-6">
                <h2 class="section-title">Contáctanos</h2>
                <p>Estamos para servirte. Escríbenos para reservaciones, eventos o consultas.</p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-phone"></i> +593 99 123 4567</li>
                    <li><i class="fas fa-envelope"></i> contacto@laesquinadelasalitas.com</li>
                    <li><i class="fas fa-map-marker-alt"></i> Av. 9 de Octubre, Guayaquil</li>
                </ul>
            </div>
            <div class="col-lg-6">
                <div class="card-custom p-4">
                    <form action="php/procesar_contacto.php" method="post" data-validate="true">
                        <div class="mb-3">
                            <input type="text" class="form-control" name="nombre" placeholder="Nombre completo" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" class="form-control" name="email" placeholder="Correo electrónico" required>
                        </div>
                        <div class="mb-3">
                            <input type="text" class="form-control" name="telefono" placeholder="Teléfono">
                        </div>
                        <div class="mb-3">
                            <textarea class="form-control" name="mensaje" placeholder="Tu mensaje" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary-custom w-100">Enviar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
