<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se incorporan las clases necesarias
require_once dirname(__DIR__) . '/models/NewsDAO.php';
require_once dirname(__DIR__) . '/models/AppointmentDAO.php';

// Se define la clase 'IndexController'
class IndexController {

    // Se define el método 'showIndex()', que mostrará la página de inicio
    public function showIndex(): void {

        // Se recuperan los posibles mensajes guardados en la sesión y se eliminan de la misma
        $registerFeedback = $_SESSION['success'] ?? null;
        unset($_SESSION['success']);

        // Se obtienen los datos de la noticia más reciente
        $newsDAO = new NewsDAO();
        $newsData = $newsDAO->lastNews();

        // Se obtienen los datos de la próxima cita de un usuario con sesión iniciada
        $AppointmentDAO = new AppointmentDAO();
        $appointment = null;

        if (Auth::isAdmin()) {
            $appointment = $AppointmentDAO->lastApt();
        } elseif (Auth::isUser()) {
            $appointment = $AppointmentDAO->searchByIdUserLastApt($_SESSION['user_id']);
        }

        // Se entregan los datos a la vista
        $indexActive = 'active';

        require dirname(__DIR__) . '/views/index_view.php';
    }

}
