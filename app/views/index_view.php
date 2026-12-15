<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se añade el head y el header
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

// Se recogen las variables de otros archivos
/** @var array $feedback */
/** @var ?News $newsData */
/** @var ?Appointment $appointment */

?>
<section>
    <div class="container">
        <?php if (isset($feedback['session']['message'])): ?>
        <div class="d-flex justify-content-center my-5">
            <div class="alert theme-success theme-border w-100 justify-content-center" role="alert">
                <p><?= $feedback['session']['message'] ?></p>
            </div>
        </div>
    <?php endif; ?>
        <h2 class="text-center">NOVEDADES</h2>
        <?php if ($newsData !== null): ?>
            <div class="card card-row d-none lg:d-flex w-100 mt-5">
                <img src="<?= BASE_PATH ?>assets/img/news/<?= htmlspecialchars($newsData->getImage(), ENT_QUOTES, SITE_CODIFICATION) ?>" class="card-img-start w-50 object-fit-cover" alt="">
                <div class="card-body">
                    <h3 class="card-title h4"><?= htmlspecialchars($newsData->getTitle(), ENT_QUOTES, SITE_CODIFICATION) ?></h3>
                    <p class="card-text"><?= nl2br(htmlspecialchars($newsData->getText(), ENT_QUOTES, SITE_CODIFICATION)) ?></p>
                    <p class="card-text"><small class="fg-2"><?= htmlspecialchars($newsData->getDateTime(), ENT_QUOTES, SITE_CODIFICATION) ?> - <?= htmlspecialchars($newsData->getUserName(), ENT_QUOTES, SITE_CODIFICATION) ?></small></p>
                    <?php if (Auth::isAdmin()): ?>
                        <div class="d-flex justify-content-center">
                            <div class="alert flex-column theme-info theme-border w-100 align-items-center" role="alert">
                                <p class="h4">¿Quieres modificar esta noticia?</p>
                                <p>Hazlo <a href="<?= BASE_PATH ?>noticias-administracion.php?modificarNoticia=<?= $newsData->getIdNews() ?>">aquí</a>.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card d-flex lg:d-none w-100 mt-5">
                <img src="<?= BASE_PATH ?>assets/img/news/<?= htmlspecialchars($newsData->getImage(), ENT_QUOTES, SITE_CODIFICATION) ?>" class="card-img-top" alt="">
                <div class="card-body">
                    <h3 class="card-title h4"><?= htmlspecialchars($newsData->getTitle(), ENT_QUOTES, SITE_CODIFICATION) ?></h3>
                    <p class="card-text"><?= nl2br(htmlspecialchars($newsData->getText(), ENT_QUOTES, SITE_CODIFICATION)) ?></p>
                    <p class="card-text"><small class="fg-2"><?= htmlspecialchars($newsData->getDateTime(), ENT_QUOTES, SITE_CODIFICATION) ?> - <?= htmlspecialchars($newsData->getUserName(), ENT_QUOTES, SITE_CODIFICATION) ?></small></p>
                    <?php if (Auth::isAdmin()): ?>
                        <div class="d-flex justify-content-center">
                            <div class="alert flex-column theme-info theme-border w-100 align-items-center" role="alert">
                                <p class="h4">¿Quieres modificar esta noticia?</p>
                                <p>Hazlo <a href="<?= BASE_PATH ?>noticias-administracion.php?modificarNoticia=<?= $newsData->getIdNews() ?>">aquí</a>.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="d-flex justify-content-center mt-5">
                <div class="alert theme-secondary theme-contrast theme-border w-100 justify-content-center" role="alert">
                    <p>No hay noticias disponibles.</p>
                </div>
            </div>
        <?php endif; ?>
        <?php if (Auth::isAdmin()): ?>
            <div class="d-flex justify-content-center mt-5">
                <div class="alert flex-column theme-accent theme-border w-100 align-items-center" role="alert">
                    <p class="h4">¿Quieres publicar una noticia?</p>
                    <p>Hazlo <a href="<?= BASE_PATH ?>noticias-administracion.php">aquí</a>.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<section class="mt-9 py-9">
    <div class="container">
        <h2 class="text-center">CITACIONES</h2>
        <?php if (!Auth::isLogin()): ?>
            <div class="d-flex justify-content-center mt-5">
                <div class="alert flex-column theme-accent theme-border w-100 align-items-center" role="alert">
                    <p class="h4">¿Quieres publicar una noticia?</p>
                    <p><a href="<?= BASE_PATH ?>registro.php">Regístrate</a> o <a href="<?= BASE_PATH ?>login.php">inicia sesión</a>, solicita una cita y te atenderemos.</p>
                </div>
            </div>
        <?php elseif (Auth::isAdmin()): ?>
            <?php if ($appointment !== null): ?>
            <div class="d-flex justify-content-center mt-5">
                <div class="alert flex-column theme-info theme-border w-100 align-items-center" role="alert">
                    <p class="h4">Próxima cita:</p>
                    <p><strong>Usuario:</strong> <?= htmlspecialchars($appointment->getName(), ENT_QUOTES, SITE_CODIFICATION) ?></p>
                    <p><strong>Fecha:</strong> <?= htmlspecialchars($appointment->getDateTime(), ENT_QUOTES, SITE_CODIFICATION) ?></p>
                    <p><strong>Motivo:</strong> <?= nl2br(htmlspecialchars($appointment->getReason(), ENT_QUOTES, SITE_CODIFICATION)) ?></p>
                </div>
            </div>
            <?php endif; ?>
        <?php elseif (Auth::isUser()): ?>
            <?php if ($appointment !== null): ?>
            <div class="d-flex justify-content-center mt-5">
                <div class="alert flex-column theme-info theme-border w-100 align-items-center" role="alert">
                    <p class="h4">Próxima cita:</p>
                    <p><strong>Fecha:</strong> <?= htmlspecialchars($appointment->getDateTime(), ENT_QUOTES, SITE_CODIFICATION) ?></p>
                    <p><strong>Motivo:</strong> <?= nl2br(htmlspecialchars($appointment->getReason(), ENT_QUOTES, SITE_CODIFICATION)) ?></p>
                    <p><strong>¿Quieres modificarla o eliminarla?</strong> Hazlo <a href="<?= BASE_PATH ?>citaciones.php?modificarCita=<?= $appointment->getId() ?>">aquí</a>.</p>
                </div>
            </div>
            <?php endif; ?>
            <div class="d-flex justify-content-center mt-5">
                <div class="alert flex-column theme-accent theme-border w-100 align-items-center" role="alert">
                    <p class="h4">¿Quieres publicar una noticia?</p>
                    <p><a href="<?= BASE_PATH ?>citaciones.php">Solicita una cita</a> y te atenderemos.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php

// Se añade el footer
require __DIR__ . '/partials/footer.php';
