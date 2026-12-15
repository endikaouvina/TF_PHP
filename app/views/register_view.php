<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se añade el head y el header
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

// Se recogen las variables de otros archivos
/** @var array $registerFeedback */

?>

<!-- FORMULARIO DE REGISTRO -->
<div class="container">
    <h2 class="text-center">REGISTRARSE</h2>
    <?php if (isset($registerFeedback['userRegistered'])): ?>
    <div class="d-flex d-column justify-content-center mt-5">
        <div class="alert theme-danger theme-border w-100 justify-content-center" role="alert">
            <p><?= $registerFeedback['userRegistered'] ?></p>
        </div>
    </div>
    <?php endif; ?>
    <?php require __DIR__ . '/partials/register_form.php'; ?>
    <div class="d-flex d-column justify-content-center mt-5">
        <div class="alert theme-secondary theme-border w-100 justify-content-center" role="alert">
            <p>¿Tienes ya una cuenta? Inicia sesión <a href="<?= BASE_PATH ?>login.php">aquí</a>.</p>
        </div>
    </div>
</div>

<?php

// Se añade el footer
require __DIR__ . '/partials/footer.php';
