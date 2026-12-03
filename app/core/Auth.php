<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se incorporan las clases necesarias
require_once dirname(__DIR__) . '/models/UserDAO.php';

// Se define la clase 'Auth'
class Auth {

    // Se define el método 'isLogin()', que indicará si existe un usuario con la sesión iniciada
    public static function isLogin(): bool {
        return isset($_SESSION['user_id']);
    }

    // Se define el método 'isUser()', que indicará si existe un usuario con la sesión iniciada y con el rol usuario
    public static function isUser(): bool {

        if (self::isLogin()) {

            // Se busca el usuario con la sesión iniciada
            $userDAO = new UserDAO();
            $user = $userDAO->searchById($_SESSION['user_id']);

            // Se obtiene el rol del usuario
            $rol = $user->getRol();

            // Si el rol es de usuario, se devuelve true
            if ($rol === 'user') {
                return true;
            }

        }

        return false;
    }

    // Se define el método 'isAdmin()', que indicará si existe un usuario con la sesión iniciada y con el rol de administrador
    public static function isAdmin(): bool {

        if (self::isLogin()) {

            // Se busca el usuario con la sesión iniciada
            $userDAO = new UserDAO();
            $user = $userDAO->searchById($_SESSION['user_id']);

            // Se obtiene el rol del usuario
            $rol = $user->getRol();

            // Si el rol es de administrador, se devuelve true
            if ($rol === 'admin') {
                return true;
            }

        }

        return false;
    }

}
