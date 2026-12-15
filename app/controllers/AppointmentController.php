<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se incorporan las clases necesarias
require_once dirname(__DIR__) . '/core/Auth.php';
require_once dirname(__DIR__) . '/core/FormValidator.php';
require_once dirname(__DIR__) . '/models/AppointmentDAO.php';
require_once dirname(__DIR__) . '/models/Appointment.php';
require_once dirname(__DIR__) . '/models/UserDAO.php';

// Se declara la clase 'AppointmentController'
class AppointmentController {

    // Se define el método 'showAdminPanel()', que mostrará los usuarios con rol 'user'

    // Se define el método 'showAppointments()', que mostrará las citas de un usuario a partir de su id
    public function showAppointments(): void {

        // Se recuperan los posibles mensajes guardados en la sesión y se eliminan de la misma
        $feedback = $_SESSION['feedback'] ?? null;
        unset($_SESSION['feedback']);

        // Se determina el id del usuario
        $idUser = null;

        if (Auth::isAdmin() && isset($_GET['usuario']) && is_string($_GET['usuario']) && mb_check_encoding($_GET['usuario'], SITE_CODIFICATION)) {
            $idUser = filter_var($_GET['usuario'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        }

        if (Auth::isUser()) {
            $idUser = $_SESSION['user_id'];
        }

        // Se obtienen las citas de un usuario a partir de su id
        $appointmentDAO = new AppointmentDAO();
        $appointments = null;

        if ($idUser !== null && $idUser !== false) {
            $appointments = $appointmentDAO->searchByIdUser($idUser);
        }

        // Si se ha recibido el parámetro 'modificarCita' en la URL, se comprueba que el valor sea un número y se llama a la función 'searchByIdAppointment'
        $idAppointment = $_GET['modificarCita'] ?? '';
        $appointmentData = null;

        if (is_string($idAppointment) && mb_check_encoding($idAppointment, SITE_CODIFICATION)) {
            $idAppointment = filter_var($idAppointment, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        }

        if ($idAppointment) {
            $appointmentData = $appointmentDAO->searchByIdAppointment($idAppointment, (int) $idUser);
        }

        // Se obtienen todos los usuarios
        $userDAO = new UserDAO();
        $users = $userDAO->list();

        // Se obtienen los datos del usuario seleccionado
        $userData = null;

        if ($idUser !== null && $idUser !== false) {
            $userData = $userDAO->searchById($idUser);
        }

        // Se entregan los datos a la vista
        $pageTitle = null;
        $aptAdminActive = null;
        $appointmentsActive = null;

        if (Auth::isAdmin()) {
            $pageTitle = 'Citaciones (administración) | ';
            $aptAdminActive = 'active';
        } else {
            $pageTitle = 'Citaciones | ';
            $appointmentsActive = 'active';
        }

        require dirname(__DIR__) . '/views/appointment_view.php';
    }

    // Se define el método 'processForm()', que validará los datos recibidos y llamará a una función u otra dependiendo de si hay que crear una nueva cita o modificar una existente
    public function processForm(): void {

        // Se recogen los datos del formulario
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        $reason = $_POST['reason'] ?? '';
        $idUser = $_POST['idUser'] ?? '';
        $idAppointment = $_POST['idAppointment'] ?? '';

        if (Auth::isUser()) {
            $idUser = (string) $_SESSION['user_id'];
        }

        // Se valida el formulario y se guarda el feedback en la variable '$feedback'
        $feedback = FormValidator::validateAppointmentForm($date, $time, $reason, $idUser, $idAppointment);

        // Si los datos son válidos, se continúa la validación
        if ($feedback['date']['validated'] && $feedback['time']['validated'] && $feedback['reason']['validated'] && $feedback['idUser']['validated']) {

            $appointmentDAO = new AppointmentDAO();

            // Se busca en la BBDD si existe alguna cita con la fecha y hora seleccionadas
            $appointmentExists = $appointmentDAO->searchByDateTime($feedback['dateTime'], (int) $feedback['idAppointment']['inputValue'], (int) $idUser);

            // Si se ha encontrado alguna cita coincidente, en la variable de sesión se guarda el contenido de la variable '$feedback' y el mensaje de cita ya existente; de lo contrario, se continúa con el proceso de validación
            if ($appointmentExists) {
                $_SESSION['feedback'] = $feedback;
                $_SESSION['feedback']['appointmentExists'] = [
                    'alertClass' => 'theme-warning',
                    'message' => 'Existe ya una cita con la fecha y hora seleccionadas' . (Auth::isAdmin() ? ' para el usuario seleccionado' : '') . '. Por favor, elige otra fecha u hora o elimina la cita existente.'
                ];
            } else {

                // Si se ha recibido un id, se sigue la validación para modificar una cita
                if (isset($_POST['idAppointment'])) {

                    // Si el id recibido tiene un formato válido, se obtienen los datos correspondientes a esa cita si la cita existe, corresponde al usuario que ha iniciado sesión y la fecha y la hora aún no han pasado
                    if ($feedback['idAppointment']['validated']) {
                        $appointment = $appointmentDAO->searchByIdAppointment($feedback['idAppointment']['inputValue'], (int) $idUser);

                        if ($appointment !== null) {

                            // Se modifican la fecha y el motivo de la cita con los datos recibidos
                            $appointment->setDate($feedback['dateTime']);
                            $appointment->setReason($feedback['reason']['inputValue']);

                            // Se modifica la cita en la BBDD
                            $appointmentModified = $appointmentDAO->modifyAppointment($appointment);

                            // Se guarda en la variable de sesión si la cita ha sido modificada o no, y en caso afirmativo, se redirige de nuevo a la página de citaciones (sin parámetros)
                            if ($appointmentModified) {
                                $_SESSION['feedback']['appointmentMessage'] = [
                                    'alertClass' => 'theme-success',
                                    'message' => 'La cita ha sido modificada correctamente.'
                                ];
                                $url = 'Location: ' . BASE_PATH . (Auth::isAdmin() ? 'citaciones-administracion.php' : 'citaciones.php')
                                    . (Auth::isAdmin() ? '?usuario=' . $idUser : '');
                                header($url);
                                exit();
                            }
                        }
                    }

                    // En la variable de sesión se guarda el contenido de la variable '$feedback' y el mensaje de error
                    $_SESSION['feedback'] = $feedback;
                    $_SESSION['feedback']['appointmentMessage'] = [
                        'alertClass' => 'theme-danger',
                        'message' => 'No ha sido posible modificar la cita. Por favor, inténtalo de nuevo más tarde.'
                    ];

                } else {

                    // Si no se ha recibido ningún id, se crea una nueva cita
                    $appointment = new Appointment(null, $feedback['dateTime'], $feedback['reason']['inputValue']);

                    // Se registra la cita en la BBDD
                    $appointmentRegistered = $appointmentDAO->registerAppointment($appointment, (int) $idUser);

                    // Se guarda en la variable de sesión si la cita ha sido creada o no, y en caso afirmativo, se redirige de nuevo a la página de citaciones (sin parámetros)
                    if ($appointmentRegistered) {
                        $_SESSION['feedback']['appointmentMessage'] = [
                            'alertClass' => 'theme-success',
                            'message' => 'La cita ha sido registrada correctamente.'
                        ];
                        $url = 'Location: ' . BASE_PATH . (Auth::isAdmin() ? 'citaciones-administracion.php' : 'citaciones.php')
                            . (Auth::isAdmin() ? '?usuario=' . $idUser : '');
                        header($url);
                        exit();
                    } else {
                        // En la variable de sesión se guarda el contenido de la variable '$feedback' y el mensaje de error
                        $_SESSION['feedback'] = $feedback;
                        $_SESSION['feedback']['appointmentMessage'] = [
                            'alertClass' => 'theme-danger',
                            'message' => 'No ha sido posible registrar la cita. Por favor, inténtalo de nuevo más tarde.'
                        ];
                    }
                }

            }

        } else {
            // En la variable de sesión se guarda el contenido de la variable '$feedback'
            $_SESSION['feedback'] = $feedback;
        }

        // Si algún dato no es correcto o la cita que se quiere modificar no es del usuario que ha iniciado sesión o ha pasado la fecha y la hora de la cita, se redirige de nuevo a la página de citaciones con el parámetro GET recibido en la petición, si la hay
        $url = 'Location: ' . BASE_PATH . (Auth::isAdmin() ? 'citaciones-administracion.php' : 'citaciones.php')
            . (($feedback['idUser']['validated'] || $feedback['idAppointment']['validated']) ? '?' : '')
            . ($feedback['idUser']['validated'] ? 'usuario=' . $feedback['idUser']['inputValue'] : '')
            . (($feedback['idUser']['validated'] && $feedback['idAppointment']['validated']) ? '&' : '')
            . (($feedback['idAppointment']['validated'] && ($feedback['idUser']['validated'] || Auth::isUser())) ? 'modificarCita=' . $feedback['idAppointment']['inputValue'] : '');
        header($url);
        exit();

    }

    // Se define el método 'deleteAppointment()', que eliminará de la BBDD la cita solicitada
    public function deleteAppointment(): void {

        // Se recoge el id del usuario y se valida
        $idUser = $_GET['usuario'] ?? '';

        if (Auth::isUser()) {
            $idUser = $_SESSION['user_id'];
        }

        if (is_string($idUser) && mb_check_encoding($idUser, SITE_CODIFICATION)) {
            $idUser = filter_var($idUser, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        }

        // Se recoge el id de la cita y se valida
        $idAppointment = $_GET['eliminarCita'] ?? '';

        if (is_string($idAppointment) && mb_check_encoding($idAppointment, SITE_CODIFICATION)) {
            $idAppointment = filter_var($idAppointment, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 2147483647]]);
        }

        if ($idAppointment) {

            $appointmentDAO = new AppointmentDAO();
            $appointment = $appointmentDAO->searchByIdAppointment($idAppointment, (int) $idUser);

            if ($appointment !== null) {
                // Se elimina la cita en la BBDD
                $appointmentDeleted = $appointmentDAO->deleteAppointment($appointment);

                // Se guarda en la variable de sesión si la cita ha sido creada o no, y en caso afirmativo, se redirige de nuevo a la página de citaciones (sin parámetros)
                if ($appointmentDeleted) {
                    $_SESSION['feedback']['appointmentMessage'] = [
                        'alertClass' => 'theme-success',
                        'message' => 'La cita ha sido eliminada correctamente.'
                    ];
                    $url = 'Location: ' . BASE_PATH . (Auth::isAdmin() ? 'citaciones-administracion.php' : 'citaciones.php')
                        . (Auth::isAdmin() ? '?usuario=' . $idUser : '');
                    header($url);
                    exit();
                }
            }

        }

        $_SESSION['feedback']['appointmentMessage'] = [
            'alertClass' => 'theme-danger',
            'message' => 'No ha sido posible eliminar la cita. Por favor, inténtalo de nuevo más tarde.'
        ];

        $url = 'Location: ' . BASE_PATH . (Auth::isAdmin() ? 'citaciones-administracion.php' : 'citaciones.php')
            . (Auth::isAdmin() ? '?usuario=' . $idUser : '');
        header($url);
        exit();
    }

}
