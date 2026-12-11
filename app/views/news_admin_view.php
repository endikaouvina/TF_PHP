<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se añade el head y el header
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

// Se recogen las variables de otros archivos
/** @var News[] $news */
/** @var array $feedback */
/** @var ?News $newsData */

?>

<div class="container">

    <!-- FORMULARIO DE REGISTRO/MODIFICACIÓN DE NOTICIAS -->
    <?php if (isset($_GET['registrarNoticia']) || isset($_GET['modificarNoticia'])): ?>
        <h2 class="text-center align-middle"><?= isset($_GET['registrarNoticia']) ? 'REGISTRAR NOTICIA' : 'MODIFICAR NOTICIA' ?></h2>
        <?php if (isset($feedback['newsMessage']['alertClass']) && isset($feedback['newsMessage']['message']) && $feedback['newsMessage']['alertClass'] === 'theme-danger'): ?>
            <div class="d-flex d-column justify-content-center mt-5">
                <div class="alert theme-danger theme-border w-100 justify-content-center" role="alert">
                    <p><?= $feedback['newsMessage']['message'] ?></p>
                </div>
            </div>
        <?php endif; ?>
        <form action="<?= BASE_PATH ?>noticias-administracion.php" method="post" enctype="multipart/form-data">
            <?php if (isset($_GET['modificarNoticia']) && $newsData !== null): ?>
                <div class="row g-2 gap-4">
                    <div class="md:col">
                        <div class="card mt-5">
                            <div class="card-header">Imagen actual:</div>
                            <img src="<?= BASE_PATH . 'assets/img/news/' . htmlspecialchars($newsData->getImage(), ENT_QUOTES, SITE_CODIFICATION) ?>" class="img-fluid" alt="">
                            <div class="card-footer"><small class="fg-2">Para mantener la misma imagen, no selecciones ninguna.</small></div>
                        </div>
                    </div>
                    <div class="md:col">
            <?php endif; ?>
                        <div class="form-floating mt-5">
                            <label for="img">Imagen <?= isset($_GET['registrarNoticia']) ? '*' : '' ?></label>
                            <input type="file" class="form-control <?= $feedback['img']['inputClass'] ?? '' ?>" name="img" id="img" accept="<?= implode(',', array_keys(FORM_IMG_ALLOWED_TYPES)) ?>">
                        </div>
                        <?php if (isset($feedback['img']['feedbackClass']) && isset($feedback['img']['feedbackMessage'])): ?>
                            <div class="pt-1 ps-5 pe-5 <?= $feedback['img']['feedbackClass'] ?>"><?= $feedback['img']['feedbackMessage'] ?></div>
                        <?php endif; ?>
                        <p class="pt-1 px-5 m-0"><small class="fg-2">Se admiten los siguientes formatos: <?= mb_strtoupper(str_replace('.', '', implode(', ', array_values(FORM_IMG_ALLOWED_TYPES)))) ?>.</small></p>
                        <div class="form-floating mt-5">
                            <label for="title">Título *</label>
                            <input type="text" name="title" id="title" class="form-control <?= $feedback['title']['inputClass'] ?? '' ?>" maxlength="<?= FORM_NEWS_TITLE_MAX_RANGE ?>" value="<?= htmlspecialchars($feedback['title']['inputValue'] ?? ($newsData !== null ? $newsData->getTitle() : ''), ENT_QUOTES, SITE_CODIFICATION) ?>" placeholder="">
                        </div>
                        <?php if (isset($feedback['title']['feedbackClass']) && isset($feedback['title']['feedbackMessage'])): ?>
                            <div class="pt-1 ps-5 pe-5 <?= $feedback['title']['feedbackClass'] ?>"><?= $feedback['title']['feedbackMessage'] ?></div>
                        <?php endif; ?>
            <?php if (isset($_GET['modificarNoticia']) && $newsData !== null): ?>
                    </div>
                </div>
            <?php endif; ?>
            <div class="form-floating mt-5">
                <label for="text">Texto *</label>
                <textarea name="text" id="text" class="form-control <?= $feedback['text']['inputClass'] ?? '' ?>" maxlength="<?= FORM_NEWS_TEXT_MAX_RANGE ?>" placeholder=""><?= htmlspecialchars($feedback['text']['inputValue'] ?? ($newsData !== null ? $newsData->getText() : ''), ENT_QUOTES, SITE_CODIFICATION) ?></textarea>
            </div>
            <?php if (isset($feedback['text']['feedbackClass']) && isset($feedback['text']['feedbackMessage'])): ?>
                <div class="pt-1 ps-5 pe-5 <?= $feedback['text']['feedbackClass'] ?>"><?= $feedback['text']['feedbackMessage'] ?></div>
            <?php endif; ?>
            <?php if (isset($_GET['modificarNoticia']) && $newsData !== null): ?>
                <input type="hidden" name="idNews" value="<?= $newsData->getIdNews() ?>">
            <?php endif; ?>
            <button type="submit" class="btn-solid mt-5 theme-inverse"><?= isset($_GET['registrarNoticia']) ? 'Registrar noticia' : 'Modificar noticia' ?></button>
            <a href="<?= BASE_PATH ?>noticias-administracion.php"><button type="button" class="btn-solid theme-secondary mt-5 ms-5">Cancelar</button></a>
        </form>
        <hr class="border-2 my-7">
    <?php endif; ?>

    <!-- LISTADO DE NOTICIAS -->
    <h2 class="text-center">NOTICIAS</h2>
    <?php if (isset($feedback['newsMessage']['alertClass']) && isset($feedback['newsMessage']['message']) && !isset($_GET['registrarNoticia']) && !isset($_GET['modificarNoticia'])): ?>
        <div class="d-flex d-column justify-content-center mt-5">
            <div class="alert theme-border w-100 justify-content-center <?= $feedback['newsMessage']['alertClass'] ?>" role="alert">
                <p><?= $feedback['newsMessage']['message'] ?></p>
            </div>
        </div>
    <?php endif; ?>
    <?php if (!isset($_GET['registrarNoticia']) && !isset($_GET['modificarNoticia'])): ?>
        <a href="<?= BASE_PATH ?>noticias-administracion.php?registrarNoticia"><button type="button" class="btn-solid theme-inverse">Registrar noticia</button></a>
    <?php endif; ?>
    <div class="table-responsive mt-5 news-table">
        <table class="table table-hover table-bordered">
            <thead>
                <tr class="theme-secondary">
                    <th class="text-center align-middle">Imagen</th>
                    <th class="text-center align-middle">Título</th>
                    <th class="text-center align-middle">Texto</th>
                    <th class="text-center align-middle">Fecha</th>
                    <th class="text-center align-middle">Usuario</th>
                    <th class="text-center align-middle">Modificar</th>
                    <th class="text-center align-middle">Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($news !== null && count($news) > 0): ?>
                    <?php foreach ($news as $new): ?>
                        <tr>
                            <td class="text-center align-middle"><img src="<?= BASE_PATH . 'assets/img/news/' . htmlspecialchars($new->getImage(), ENT_QUOTES, SITE_CODIFICATION) ?>" loading="lazy" alt=""></td>
                            <td class="text-center align-middle"><?= htmlspecialchars($new->getTitle(), ENT_QUOTES, SITE_CODIFICATION) ?></td>
                            <td class="text-center align-middle">
                                <div class="news-text"><?= nl2br(htmlspecialchars($new->getText(), ENT_QUOTES, SITE_CODIFICATION)) ?></div>
                            </td>
                            <td class="text-center align-middle"><?= htmlspecialchars($new->getDateTime(), ENT_QUOTES, SITE_CODIFICATION) ?></td>
                            <td class="text-center align-middle"><?= htmlspecialchars($new->getUserName(), ENT_QUOTES, SITE_CODIFICATION) ?></td>
                            <td class="text-center align-middle"><a href="<?= BASE_PATH ?>noticias-administracion.php?modificarNoticia=<?= $new->getIdNews() ?>">Modificar</a></td>
                            <td class="text-center align-middle"><a href="<?= BASE_PATH ?>noticias-administracion.php?eliminarNoticia=<?= $new->getIdNews() ?>">Eliminar</a></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td class="text-center align-middle" colspan="7">No hay noticias creadas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php

// Se añade el footer
require __DIR__ . '/partials/footer.php';
