<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se prepara el entorno del proyecto
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/debug.php';

// Si no existe un usuario con la sesión iniciada y con rol 'admin', se le redirige a la página de login
if (!Auth::isAdmin()) {
    header('Location: ' . BASE_PATH . 'login.php');
    exit();
}

// Se incluye el controlador de la página de usuarios
require_once dirname(__DIR__) . '/app/controllers/AppointmentController.php';

// Se pone en marcha el controlador y se solicita la página de usuarios
$controller = new AppointmentController();

// Si se ha enviado un formulario (POST) o se ha solicitado eliminar un usuario (GET), se procesa; sino, se muestran los datos
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->processForm();
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['eliminarCita'])) {
    $controller->deleteAppointment();
} else {
    $controller->showAppointments();
}
