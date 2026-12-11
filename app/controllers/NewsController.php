<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se incorporan los modelos necesarios
require_once dirname(__DIR__) . '/core/FormValidator.php';
require_once dirname(__DIR__) . '/models/NewsDAO.php';

// Se define la clase 'NewsController'
class NewsController {

    // Se define el método 'processImg()', que moverá la imagen a su ubicación definitiva, y retorna el nombre único si se ha movido correctamente o false en caso contrario
    private static function processImg(array $img, string $mime): bool|string {

        // Se asegura que la carpeta de destino exista en el servidor
        if (!is_dir(SITE_UPLOAD_IMG_NEWS) && !mkdir(SITE_UPLOAD_IMG_NEWS, MKDIR_PERMISSIONS, true)) {
            return false;
        }

        // Se genera un nombre único para la imagen, con la extensión correspondiente
        $imgUniqueName = bin2hex(random_bytes(16)) . FORM_IMG_ALLOWED_TYPES[$mime];

        // Se construye la ruta de destino y se intenta mover la imagen
        $imgPath = SITE_UPLOAD_IMG_NEWS . '/' . $imgUniqueName;

        if (!move_uploaded_file($img['tmp_name'], $imgPath)) {
            return false;
        }

        return $imgUniqueName;
    }

    // Se define el método 'showNews()', que mostrará el listado de noticias
    public function showNews(): void {

        // Se obtienen los datos de todas las noticias
        $newsDAO = new NewsDAO();
        $news = $newsDAO->list();

        // Se entregan los datos a la vista
        $pageTitle = 'Noticias | ';
        $newsActive = 'active';

        require_once dirname(__DIR__) . '/views/news_view.php';
    }

    // Se define el método 'showAdminNews(), que mostrará el listado de noticias para poder administrarlas
    public function showAdminNews(): void {

        // Se recuperan los posibles mensajes guardados en la sesión y se eliminan de la misma
        $feedback = $_SESSION['feedback'] ?? null;
        unset($_SESSION['feedback']);

        // Se obtienen los datos de todas las noticias
        $newsDAO = new NewsDAO();
        $news = $newsDAO->list();

        // Si se ha recibido el parámetro 'modificarNoticia' en la URL, se comprueba que el valor sea un número y se llama a la función 'searchById'
        $idNews = $_GET['modificarNoticia'] ?? '';
        $newsData = null;

        if (is_string($idNews) && mb_check_encoding($idNews, SITE_CODIFICATION)) {
            $idNews = filter_var($idNews, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
            if ($idNews) {
                $newsData = $newsDAO->searchById($idNews);
            }
        }

        // Se entregan los datos a la vista
        $pageTitle = 'Noticias (administración) | ';
        $newsAdminActive = 'active';

        require_once dirname(__DIR__) . '/views/news_admin_view.php';
    }

    // Se define el método 'processForm()', que procesará tanto el formulario de registro como el de modificación de una noticia
    public function processForm(): void {

        // Se recogen los datos del formulario
        $img = $_FILES['img'] ?? null;
        $title = $_POST['title'] ?? '';
        $text = $_POST['text'] ?? '';
        $idNews = $_POST['idNews'] ?? '';

        // Se comprueba que se haya seleccionado una imagen
        $imgSelected = is_array($img) && ($img['error'] ?? null) !== UPLOAD_ERR_NO_FILE;

        // Se valida el formulario y se guarda el feedback en la variable '$feedback'
        $feedback = FormValidator::validateNewsForm($img, $title, $text, $idNews);

        // Si los datos recibidos se validan correctamente, se continúa el proceso de registro
        if (($feedback['img']['validated'] || !$imgSelected) && $feedback['title']['validated'] && $feedback['text']['validated']) {

            $newsDAO = new NewsDAO();

            // Si se ha recibido una imagen y se ha validado, se mueve a su sitio y se guarda el nombre en la variable '$imgName'
            $imgName = false;

            if ($feedback['img']['validated']) {
                $imgName = self::processImg($img, $feedback['img']['mime']);
            }

            // Si se ha recibido un id, se sigue la validación para modificar una noticia si la imagen ha sido movida a su ubicación (en caso de haber sido seleccionada)
            if (isset($_POST['idNews'])) {

                if ($imgName || !$imgSelected) {

                    // Si el id recibido tiene un formato válido, se obtienen los datos correspondientes a esa noticia
                    if ($feedback['idNews']['validated']) {
                        $news = $newsDAO->searchById($feedback['idNews']['inputValue']);

                        if ($news !== null) {

                            // Se guarda el nombre de la imagen antigua
                            $oldImgName = $news->getImage();

                            // Se modifican los datos de la noticia con los datos recibidos
                            $news->setTitle($feedback['title']['inputValue']);
                            $news->setText($feedback['text']['inputValue']);

                            if ($imgName) {
                                $news->setImage($imgName);
                            }

                            // Se modifica la noticia en la BBDD
                            $newsModified = $newsDAO->modifyNews($news);

                            // Si se ha modificado correctamente, se elimina del servidor la imagen antigua (si se ha seleccionado una nueva), se guarda en la sesión el mensaje de confirmación y se redirige de nuevo a la página de noticias (administración), sin parámetros
                            if ($newsModified) {
                                if ($imgName && is_file(SITE_UPLOAD_IMG_NEWS . '/' . $oldImgName)) {
                                    unlink(SITE_UPLOAD_IMG_NEWS . '/' . $oldImgName);
                                }

                                $_SESSION['feedback']['newsMessage'] = [
                                    'alertClass' => 'theme-success',
                                    'message' => 'La noticia ha sido modificada correctamente.'
                                ];
                                header('Location: ' . BASE_PATH . 'noticias-administracion.php');
                                exit();
                            }
                        }
                    }

                    // Si ha habido algún error, en la variable de sesión se guarda el contenido de la variable '$feedback' y el mensaje de error
                    $_SESSION['feedback'] = $feedback;
                    $_SESSION['feedback']['newsMessage'] = [
                        'alertClass' => 'theme-danger',
                        'message' => 'Ha habido un error al modificar la noticia. Por favor, inténtalo de nuevo más tarde.'
                    ];

                    // Si se ha subido una imagen, se elimina el servidor
                    if ($imgName && is_file(SITE_UPLOAD_IMG_NEWS . '/' . $imgName)) {
                        unlink(SITE_UPLOAD_IMG_NEWS . '/' . $imgName);
                    }
                } else {
                    $_SESSION['feedback'] = $feedback;

                    // Si se ha enviado la imagen, se guarda en la sesión un mensaje personalizado de error
                    if ($imgSelected) {
                        $_SESSION['feedback']['newsMessage'] = [
                            'alertClass' => 'theme-danger',
                            'message' => 'No se ha podido guardar la imagen en el servidor. Por favor, inténtalo de nuevo más tarde.'
                        ];
                    }
                }

            } else {

                // Si no se ha recibido ningún id, se sigue la validación para registrar una noticia si se ha seleccionado una imagen y se ha sido movida a su ubicación
                if ($feedback['img']['validated']) {
                    if ($imgName) {

                        // Se construye el objeto de la clase News
                        $news = new News(null, $feedback['title']['inputValue'], $imgName, $feedback['text']['inputValue'], date('Y-m-d H:i:s'), $_SESSION['user_id'], null);

                        // Si se registra la noticia correctamente, se guarda el mensaje de confirmación en la variable de sesión y se redirige a la misma página, sin parámetros
                        if ($newsDAO->registerNews($news)) {
                            $_SESSION['feedback']['newsMessage'] = [
                                'alertClass' => 'theme-success',
                                'message' => 'La noticia ha sido registrada correctamente.'
                            ];
                            header('Location: ' . BASE_PATH . 'noticias-administracion.php');
                            exit();
                        }

                        // En la variable de sesión se guarda el contenido de la variable '$feedback' y el mensaje de error
                        $_SESSION['feedback'] = $feedback;
                        $_SESSION['feedback']['newsMessage'] = [
                            'alertClass' => 'theme-danger',
                            'message' => 'Ha habido un error al registrar la noticia. Por favor, inténtalo de nuevo más tarde.'
                        ];

                        // Se elimina la imagen guardada en el servidor
                        if (is_file(SITE_UPLOAD_IMG_NEWS . '/' . $imgName)) {
                            unlink(SITE_UPLOAD_IMG_NEWS . '/' . $imgName);
                        }
                    } else {
                        $_SESSION['feedback'] = $feedback;
                        $_SESSION['feedback']['newsMessage'] = [
                            'alertClass' => 'theme-danger',
                            'message' => 'No se ha podido guardar la imagen en el servidor. Por favor, inténtalo de nuevo más tarde.'
                        ];
                    }
                } else {
                    $_SESSION['feedback'] = $feedback;
                }

            }

        } else {
            $_SESSION['feedback'] = $feedback;
        }

        // Si no se ha seleccionado ninguna imagen cuando se está modificando una noticia, se pasa a null su clave en la variable '$feedback'
        if (isset($_POST['idNews']) && !$imgSelected) {
            $_SESSION['feedback']['img'] = null;
        }

        // Si ha habido algún error, se redirige de nuevo a la página de administración de noticias
        $url = 'Location: ' . BASE_PATH . 'noticias-administracion.php' . ($feedback['idNews']['validated'] ? '?modificarNoticia=' . $feedback['idNews']['inputValue'] : (!isset($_POST['idNews']) ? '?registrarNoticia' : ''));
        header($url);
        exit();

    }

    // Se define el método 'deleteNews()', que eliminará de la BBDD la noticia solicitada
    public function deleteNews(): void {

        // Se obtiene y se valida el id de la URL
        $idNews = $_GET['eliminarNoticia'] ?? '';

        if (is_string($idNews) && mb_check_encoding($idNews, SITE_CODIFICATION)) {
            $idNews = filter_var($idNews, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        }

        if ($idNews) {

            // Se obtienen los datos de la noticia a eliminar
            $newsDAO = new NewsDAO();
            $news = $newsDAO->searchById($idNews);

            if ($news !== null) {

                // Se elimina la noticia en la BBDD
                $newsDeleted = $newsDAO->deleteNews($news);

                // Si se ha eliminado correctamente, se elimina la imagen del servidor, se guarda el mensaje en la variable de sesión y se redirige de nuevo a la página de administración de noticias, sin parámetros
                if ($newsDeleted) {
                    if (is_file(SITE_UPLOAD_IMG_NEWS . '/' . $news->getImage())) {
                        unlink(SITE_UPLOAD_IMG_NEWS . '/' . $news->getImage());
                    }

                    $_SESSION['feedback']['newsMessage'] = [
                        'alertClass' => 'theme-success',
                        'message' => 'La noticia ha sido eliminada correctamente.'
                    ];

                    header('Location: ' . BASE_PATH . 'noticias-administracion.php');
                    exit();
                }
            }

        }

        $_SESSION['feedback']['newsMessage'] = [
            'alertClass' => 'theme-danger',
            'message' => 'Ha habido un error al eliminar la noticia. Por favor, inténtalo de nuevo más tarde.'
        ];

        // Se redirige de nuevo a la página de administración de noticias, sin parámetros
        header('Location: ' . BASE_PATH . 'noticias-administracion.php');
        exit();
    }

}
