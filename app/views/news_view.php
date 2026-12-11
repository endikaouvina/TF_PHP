<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se añade el head y el header
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

// Se recogen las variables de otros archivos
/** @var News[] $news */

?>

<!-- LISTADO DE NOTICIAS -->
<div class="container">
<h2 class="text-center">NOTICIAS</h2>
<?php if ($news !== null && count($news) > 0): ?>
    <?php foreach ($news as $key => $newsData): ?>
        <div class="card card-row d-none md:d-flex w-100 mt-9">
            <?php if ($key % 2 === 0): ?>
                <img src="<?= BASE_PATH . 'assets/img/news/' . htmlspecialchars($newsData->getImage(), ENT_QUOTES, SITE_CODIFICATION) ?>" class="card-img-start w-50" <?= $key > 0 ? 'loading="lazy"' : '' ?> alt="">
            <?php endif; ?>
            <div class="card-body">
                <h3 class="card-title h4"><?= htmlspecialchars($newsData->getTitle(), ENT_QUOTES, SITE_CODIFICATION) ?></h3>
                <p class="card-text"><?= nl2br(htmlspecialchars($newsData->getText(), ENT_QUOTES, SITE_CODIFICATION)) ?></p>
                <p class="card-text"><small class="fg-2"><?= htmlspecialchars($newsData->getDateTime(), ENT_QUOTES, SITE_CODIFICATION) ?> - <?= htmlspecialchars($newsData->getUserName(), ENT_QUOTES, SITE_CODIFICATION) ?></small></p>
            </div>
            <?php if ($key % 2 !== 0): ?>
                <img src="<?= BASE_PATH . 'assets/img/news/' . htmlspecialchars($newsData->getImage(), ENT_QUOTES, SITE_CODIFICATION) ?>" class="card-img-end w-50" loading="lazy" alt="">
            <?php endif; ?>
        </div>
        <div class="card d-flex md:d-none w-100 mt-9">
            <img src="<?= BASE_PATH . 'assets/img/news/' . htmlspecialchars($newsData->getImage(), ENT_QUOTES, SITE_CODIFICATION) ?>" class="card-img-top" <?= $key > 0 ? 'loading="lazy"' : '' ?> alt="">
            <div class="card-body">
                <h3 class="card-title h4"><?= htmlspecialchars($newsData->getTitle(), ENT_QUOTES, SITE_CODIFICATION) ?></h3>
                <p class="card-text"><?= nl2br(htmlspecialchars($newsData->getText(), ENT_QUOTES, SITE_CODIFICATION)) ?></p>
                <p class="card-text"><small class="fg-2"><?= htmlspecialchars($newsData->getDateTime(), ENT_QUOTES, SITE_CODIFICATION) ?> - <?= htmlspecialchars($newsData->getUserName(), ENT_QUOTES, SITE_CODIFICATION) ?></small></p>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <div class="d-flex d-column justify-content-center">
        <div class="alert theme-secondary theme-contrast theme-border w-100 justify-content-center" role="alert">
            <p>No hay noticias disponibles.</p>
        </div>
    </div>
<?php endif; ?>
</div>

<?php

// Se añade el footer
require __DIR__ . '/partials/footer.php';
