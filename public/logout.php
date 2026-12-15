<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se prepara el entorno del proyecto
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/debug.php';

// Si no existe un usuario con la sesión iniciada, se le redirige a la página de login
if (!Auth::isLogin()) {
    header('Location: ' . BASE_PATH . 'login.php');
    exit();
}

// Se incluye el controlador de autenticación
require_once dirname(__DIR__) . '/app/controllers/AuthController.php';

// Se pone en marcha el controlador y se cierra la sesión
$controller = new AuthController();
$controller->logout();
