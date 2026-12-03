<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se incorporan las clases necesarias
require_once dirname(__DIR__) . '/core/FormValidator.php';
require_once dirname(__DIR__) . '/models/UserDAO.php';

// Se declara la clase 'UserController'
class UserController {

    // Se define el método 'showUsers()', que mostrará el listado de usuarios
    public function showUsers(): void {

        // Se recuperan los posibles mensajes guardados en la sesión y se eliminan de la misma
        $feedback = $_SESSION['feedback'] ?? null;
        unset($_SESSION['feedback']);

        // Se obtienen los datos de todos los usuarios
        $userDAO = new UserDAO();
        $users = $userDAO->list();

        // Si se ha recibido el parámetro 'modificarUsuario' en la URL, se comprueba que el valor sea un número y se llama a la función 'searchById'
        $idUser = $_GET['modificarUsuario'] ?? '';
        $userData = null;

        if (is_string($idUser) && mb_check_encoding($idUser, SITE_CODIFICATION)) {
            $idUser = filter_var($idUser, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($idUser) {
                $userData = $userDAO->searchById($idUser);
            }
        }

        // Se entregan los datos a la vista
        $pageTitle = 'Usuarios (administración) | ';
        $userAdminActive = 'active';

        require dirname(__DIR__) . '/views/users_view.php';
    }

    // Se define el método 'processForm()', que procesará tanto el formulario de registro como el de modificación de un usuario
    public function processForm(): void {

        // Se declara la variable '$feedback', que recogerá textos y clases para enviar a la vista a través de la variable de sesión
        $feedback = [];

        // Se recogen los datos del formulario
        $name = $_POST['name'] ?? '';
        $surname = $_POST['surname'] ?? '';
        $email = $_POST['email'] ?? '';
        $tel = $_POST['tel'] ?? '';
        $birth = $_POST['birth'] ?? '';
        $address = $_POST['address'] ?? '';
        $sex = $_POST['sex'] ?? '';
        $userName = $_POST['userName'] ?? '';
        $pass1 = $_POST['pass1'] ?? '';
        $pass2 = $_POST['pass2'] ?? '';
        $rol = $_POST['rol'] ?? '';
        $id = $_POST['idUser'] ?? '';

        // Se valida el formulario y se guarda el feedback en la variable '$feedback'
        $feedback = FormValidator::validateForm(isset($_POST['idUser']) ? 'adminModify' : 'register', $userName, $pass1, $pass2, $name, $surname, $email, $tel, $birth, $address, $sex, $rol, $id);

        // Si los datos recibidos se validan correctamente, se continúa el proceso de registro
        if ($feedback['name']['validated'] && $feedback['surname']['validated'] && $feedback['email']['validated'] && $feedback['tel']['validated'] && $feedback['birth']['validated'] && ($feedback['address'] === null || $feedback['address']['validated']) && $feedback['sex']['validated'] && $feedback['userName']['validated'] && ($feedback['pass1'] === null || $feedback['pass1']['validated']) && ($feedback['pass2'] === null || $feedback['pass2']['validated']) && $feedback['rol']['validated']) {

            $userDAO = new UserDAO();

            // Si se ha escrito una contraseña, se genera su hash
            $passHash = null;

            if ($feedback['pass1'] !== null) {
                $passHash = password_hash($pass1, PASSWORD_DEFAULT);
            }

            // Si se ha recibido un id, se sigue la validación para modificar un usuario
            if (isset($_POST['idUser'])) {

                // Si el id recibido tiene un formato válido, se obtienen los datos correspondientes a ese usuario
                if ($feedback['idUser']['validated']) {
                    $user = $userDAO->searchById($feedback['idUser']['inputValue']);

                    if ($user !== null) {

                        // Se modifican los datos del usuario con los datos recibidos
                        $user->setName($feedback['name']['inputValue']);
                        $user->setSurname($feedback['surname']['inputValue']);
                        $user->setEmail($feedback['email']['inputValue']);
                        $user->setTel($feedback['tel']['inputValue']);
                        $user->setBirth($feedback['birth']['inputValue']);
                        $user->setSex($feedback['sex']['inputValue']);
                        $user->setUserName($feedback['userName']['inputValue']);
                        $user->setRol($feedback['rol']['inputValue']);

                        if ($feedback['address'] !== null) {
                            $user->setAddress($feedback['address']['inputValue']);
                        }

                        if ($passHash !== null) {
                            $user->setPassHash($feedback['pass1']['inputValue']);
                        }

                        // Se modifica el usuario en la BBDD
                        $userModified = $userDAO->modifyUser($user);

                        // Se guarda en la variable de sesión si el usuario ha sido modificado o no, y en caso afirmativo, se redirige de nuevo a la página de usuarios (administración) (sin parámetros)
                        if ($userModified) {
                            $_SESSION['feedback']['userMessage'] = [
                                'alertClass' => 'theme-success',
                                'message' => 'El usuario ha sido modificado correctamente.'
                            ];
                            header('Location: ' . BASE_PATH . 'usuarios-administracion.php');
                            exit();
                        }
                    }
                }

                // En la variable de sesión se guarda el contenido de la variable '$feedback' y el mensaje de error
                $_SESSION['feedback'] = $feedback;
                $_SESSION['feedback']['userMessage'] = [
                    'alertClass' => 'theme-danger',
                    'message' => 'Ha habido un error al modificar el usuario. Por favor, inténtalo de nuevo más tarde.'
                ];

            } else {

                // Si no se ha recibido ningún id, se construye el objeto de la clase User
                $user = new User(null, $feedback['name']['inputValue'], $feedback['surname']['inputValue'], $feedback['email']['inputValue'], $feedback['tel']['inputValue'], $feedback['birth']['inputValue'], $feedback['address']['inputValue'] ?? null, $feedback['sex']['inputValue'], $feedback['userName']['inputValue'], $passHash, $rol);

                // Si se registra el usuario correctamente, se guarda el mensaje de confirmación en la variable de sesión y se redirige a la misma página, sin parámetros; de lo contrario, se guarda el contenido de la variable '$feedback'
                $userDAO = new UserDAO();

                if ($userDAO->registerUser($user)) {
                    $_SESSION['feedback']['userMessage'] = [
                        'registered' => true,
                        'alertClass' => 'theme-success',
                        'message' => 'El usuario ha sido registrado correctamente.'
                    ];
                    header('Location: ' . BASE_PATH . 'usuarios-administracion.php');
                    exit();
                }

                $_SESSION['feedback'] = $feedback;
                $_SESSION['feedback']['userMessage'] = [
                    'registered' => false,
                    'alertClass' => 'theme-danger',
                    'message' => 'Ha habido un error al registrar al usuario. Por favor, inténtalo de nuevo más tarde.'
                ];

            }

        } else {
            $_SESSION['feedback'] = $feedback;
        }

        // Si ha habido algún error, se redirige de nuevo a la página de administración de usuarios
        $url = 'Location: ' . BASE_PATH . 'usuarios-administracion.php' . ($feedback['idUser']['validated'] ? '?modificarUsuario=' . $feedback['idUser']['inputValue'] : (!isset($_POST['idUser']) ? '?registrarUsuario' : ''));
        header($url);
        exit();

    }

    // Se define el método 'deleteUser()', que eliminará de la BBDD el usuario solicitado
    public function deleteUser(): void {

        // Se obtiene y se valida el id de la URL
        $idUser = $_GET['eliminarUsuario'] ?? '';

        if (is_string($idUser) && mb_check_encoding($idUser, SITE_CODIFICATION)) {
            $idUser = filter_var($idUser, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        }

        if ($idUser) {

            $userDAO = new UserDAO();
            $user = $userDAO->searchById($idUser);

            if ($user !== null) {
                // Se elimina el usuario en la BBDD
                $userDeleted = $userDAO->deleteUser($user);

                // Si se ha eliminado correctamente, se guarda el mensaje en la variable de sesión y se redirige de nuevo a la página de administración de usuarios, sin parámetros
                if ($userDeleted) {
                    $_SESSION['feedback']['userMessage'] = [
                        'alertClass' => 'theme-success',
                        'message' => 'El usuario ha sido eliminado correctamente.'
                    ];

                    // Se redirige de nuevo a la página de administración de usuarios, sin parámetros
                    header('Location: ' . BASE_PATH . 'usuarios-administracion.php');
                    exit();
                }
            }

        }

        $_SESSION['feedback']['userMessage'] = [
            'alertClass' => 'theme-danger',
            'message' => 'Ha habido un error al eliminar el usuario. Por favor, inténtalo de nuevo más tarde.'
        ];

        // Se redirige de nuevo a la página de administración de usuarios, sin parámetros
        header('Location: ' . BASE_PATH . 'usuarios-administracion.php');
        exit();
    }

}
