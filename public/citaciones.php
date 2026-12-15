<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se prepara el entorno del proyecto
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/debug.php';

// Si no existe un usuario con la sesión iniciada y con rol 'user', se le redirige a la página de login
if (!Auth::isUser()) {
    header('Location: ' . BASE_PATH . 'login.php');
    exit();
}

// Se incluye el controlador de la página del perfil
require_once dirname(__DIR__) . '/app/controllers/AppointmentController.php';

// Se pone en marcha el controlador
$controller = new AppointmentController();

// Si se ha enviado el formulario (POST), se procesa; si se ha solicitado eliminar (GET), se elimina; sino, se muestran los datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->processForm();
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['eliminarCita'])) {
    $controller->deleteAppointment();
} else {
    $controller->showAppointments();
}
