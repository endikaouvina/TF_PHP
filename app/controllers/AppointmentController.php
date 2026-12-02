<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se incorporan las clases necesarias
require_once dirname(__DIR__) . '/core/FormValidator.php';
require_once dirname(__DIR__) . '/models/AppointmentDAO.php';
require_once dirname(__DIR__) . '/models/Appointment.php';

// Se declara la clase 'AppointmentController'
class AppointmentController {

    // Se define el método 'showAppointments()', que mostrará las citas de un usuario a partir de su id
    public function showAppointments(): void {

        // Se recuperan los posibles mensajes guardados en la sesión y se eliminan de la misma
        $feedback = $_SESSION['feedback'] ?? null;
        unset($_SESSION['feedback']);

        // Se obtienen las citas de un usuario a partir de su id
        $appointmentDAO = new AppointmentDAO();
        $appointments = $appointmentDAO->searchByIdUser($_SESSION['user_id']);

        // Si se ha recibido el parámetro 'modificarCita' en la URL, se comprueba que el valor sea un número y se llama a la función 'searchById'
        $idAppointment = $_GET['modificarCita'] ?? '';
        $appointmentData = null;

        if (is_string($idAppointment) && mb_check_encoding($idAppointment, SITE_CODIFICATION)) {
            $idAppointment = filter_var($idAppointment, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($idAppointment) {
                $appointmentData = $appointmentDAO->searchByIdAppointment($idAppointment);
            }
        }

        // Se entregan los datos a la vista
        $pageTitle = 'Citaciones | ';
        $appointmentsActive = 'active';

        require dirname(__DIR__) . '/views/appointment_view.php';
    }

    // Se define el método 'processForm()', que validará los datos recibidos y llamará a una función u otra dependiendo de si hay que crear una nueva cita o modificar una existente
    public function processForm(): void {

        // Se recogen los datos del formulario
        $date = $_POST['date'] ?? '';
        $time = $_POST['time'] ?? '';
        $reason = $_POST['reason'] ?? '';
        $idAppointment = $_POST['idAppointment'] ?? '';

        // Se valida el formulario y se guarda el feedback en la variable '$feedback'
        $feedback = FormValidator::validateAppointmentForm($date, $time, $reason, $idAppointment);

        // Si los datos son válidos, se continúa la validación
        if ($feedback['date']['validated'] && $feedback['time']['validated'] && $feedback['reason']['validated']) {

            $appointmentDAO = new AppointmentDAO();

            // Se busca en la BBDD si existe alguna cita con la fecha y hora seleccionadas
            $appointmentExists = $appointmentDAO->searchByDateTime($feedback['dateTime']);

            // Si se ha encontrado alguna cita coincidente, en la variable de sesión se guarda el contenido de la variable '$feedback' y el mensaje de cita ya existente; de lo contrario, se continúa con el proceso de validación
            if ($appointmentExists) {
                $_SESSION['feedback'] = $feedback;
                $_SESSION['feedback']['appointmentExists'] = [
                    'alertClass' => 'theme-warning',
                    'message' => 'Existe ya una cita con la fecha y hora seleccionadas. Por favor, elige otra fecha u hora o elimina la cita existente.'
                ];
            } else {

                // Si se ha recibido un id, se sigue el la validación para modificar una cita
                if (isset($_POST['idAppointment'])) {

                    // Si el id recibido tiene un formato válido, se obtienen los datos correspondientes a esa cita si la cita existe, corresponde al usuario que ha iniciado sesión y la fecha y la hora aún no han pasado
                    if ($feedback['idAppointment']['validated']) {
                        $appointment = $appointmentDAO->searchByIdAppointment($feedback['idAppointment']['inputValue']);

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
                                header('Location: ' . BASE_PATH . 'citaciones.php');
                                exit();
                            } else {
                                // En la variable de sesión se guarda el contenido de la variable '$feedback' y el mensaje de error
                                $_SESSION['feedback'] = $feedback;
                                $_SESSION['feedback']['appointmentMessage'] = [
                                    'alertClass' => 'theme-danger',
                                    'message' => 'No ha sido posible modificar la cita. Por favor, inténtalo de nuevo más tarde.'
                                ];
                            }
                        }
                    } else {
                        // Si el id recibido no tiene un formato válido, se guarda el mensaje en la variable de sesión
                        $_SESSION['feedback']['appointmentMessage'] = [
                            'alertClass' => 'theme-danger',
                            'message' => 'No ha sido posible modificar la cita. Por favor, inténtalo de nuevo más tarde.'
                        ];
                    }
                } else {

                    // Si no se ha recibido ningún id, se crea una nueva cita
                    $appointment = new Appointment(null, $feedback['dateTime'], $feedback['reason']['inputValue']);

                    // Se registra la cita en la BBDD
                    $appointmentRegistered = $appointmentDAO->registerAppointment($appointment);

                    // Se guarda en la variable de sesión si la cita ha sido creada o no, y en caso afirmativo, se redirige de nuevo a la página de citaciones (sin parámetros)
                    if ($appointmentRegistered) {
                        $_SESSION['feedback']['appointmentMessage'] = [
                                'alertClass' => 'theme-success',
                                'message' => 'La cita ha sido registrada correctamente.'
                            ];
                        header('Location: ' . BASE_PATH . 'citaciones.php');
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
        $url = 'Location: ' . BASE_PATH . 'citaciones.php' . ($feedback['idAppointment']['validated'] ? '?modificarCita=' . $feedback['idAppointment']['inputValue'] : '');
        header($url);
        exit();

    }

    // Se define el método 'deleteAppointment()', que eliminará de la BBDD la cita solicitada
    public function deleteAppointment(): void {

        // Se recoge el id de la URL
        $idAppointment = $_GET['eliminarCita'] ?? '';

        // Se valida el formulario y se guarda el feedback en la variable '$feedback'
        $feedback = FormValidator::validateAppointmentForm('', '', '', $idAppointment);

        if ($feedback['idAppointment']['validated']) {

            $appointmentDAO = new AppointmentDAO();
            $appointment = $appointmentDAO->searchByIdAppointment($feedback['idAppointment']['inputValue']);

            if ($appointment !== null) {
                // Se elimina la cita en la BBDD
                $appointmentDeleted = $appointmentDAO->deleteAppointment($appointment);

                // Se guarda en la variable de sesión si la cita ha sido creada o no, y en caso afirmativo, se redirige de nuevo a la página de citaciones (sin parámetros)
                if ($appointmentDeleted) {
                    $_SESSION['feedback']['appointmentMessage'] = [
                            'alertClass' => 'theme-success',
                            'message' => 'La cita ha sido eliminada correctamente.'
                        ];
                    header('Location: ' . BASE_PATH . 'citaciones.php');
                    exit();
                } else {
                    // En la variable de sesión se guarda el contenido de la variable '$feedback' y el mensaje de error
                    $_SESSION['feedback']['appointmentMessage'] = [
                            'alertClass' => 'theme-danger',
                            'message' => 'No ha sido posible eliminar la cita. Por favor, inténtalo de nuevo más tarde.'
                        ];
                }
            }

        }

        header('Location: ' . BASE_PATH . 'citaciones.php');
        exit();
    }

}
