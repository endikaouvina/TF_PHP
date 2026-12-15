<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se incorporan las clases necesarias
require_once dirname(__DIR__) . '/core/Database.php';
require_once __DIR__ . '/Appointment.php';

// Se define la clase 'AppointmentDAO'
class AppointmentDAO {

    // Se define la propiedad '$pdo', que almacenará la conexión a la BBDD
    private ?PDO $pdo;

    // Se define el método constructor de la clase, que establecerá la conexión a la BBDD y la asignará a '$pdo'
    public function __construct() {
        $this->pdo = Database::dbConnect();
    }

    // Se define el método 'appointmentConstruct()', que construirá un objeto de la entidad 'Appointment' con los datos de una fila de una consulta
    private function AppointmentConstruct(array $row): Appointment {
        return new Appointment(
            $row['id_cita'],
            $row['fecha_cita'],
            $row['motivo_cita'],
            $row['nombre'] ?? null
        );
    }

    // Se define el método 'lastApt()', que retornará los datos de la próxima cita de cualquier usuario
    public function lastApt(): ?Appointment {

        // Si la conexión PDO es correcta, se realiza la consulta
        if ($this->pdo) {

            $row = null;

            try {
                $sentence = $this->pdo->query(
                    'SELECT apt.id_cita, apt.fecha_cita, apt.motivo_cita, user.nombre
                    FROM citas apt
                    INNER JOIN users_data user
                        ON apt.id_user = user.id_user
                    WHERE apt.fecha_cita > NOW()
                    ORDER BY apt.fecha_cita ASC
                    LIMIT 1'
                );

                $row = $sentence->fetch();
            } catch (PDOException $e) {
                return null;
            }

            if ($row !== null && $row !== false) {
                return $this->AppointmentConstruct($row);
            }

        }

        // Si la conexión PDO es incorrecta o falla la consulta a la BBDD, se retorna null
        return null;

    }

    // Se define el método 'searchByIdUser()', que listará todas las citas de un usuario a través de su id
    public function searchByIdUser(int $idUser): ?array {

        // Si la conexión PDO es correcta, se realiza la consulta
        if ($this->pdo) {

            try {
                $sentence = $this->pdo->prepare(
                    'SELECT apt.id_cita, apt.fecha_cita, apt.motivo_cita
                    FROM citas apt
                    WHERE apt.id_user = :idUser
                    ORDER BY
                        apt.fecha_cita < NOW(),
                        CASE WHEN apt.fecha_cita >= NOW() THEN apt.fecha_cita END ASC,
                        apt.fecha_cita DESC'
                );

                $sentence->execute([
                    ':idUser' => $idUser
                ]);
            } catch (PDOException $e) {
                return null;
            }

            // Si la consulta es correcta, se devuelve un array con las citas
            $appointments = [];

            // Se convierte cada fila en un objeto de la entidad 'Appointment'
            foreach ($sentence as $row) {
                $appointments[] = $this->AppointmentConstruct($row);
            }

            return $appointments;

        }

        // Si la conexión PDO es incorrecta o falla la consulta a la BBDD, se retorna null
        return null;

    }

    // Se define el método 'searchByIdUserLastApt()', que retornará los datos de la próxima cita de un usuario a través de su id
    public function searchByIdUserLastApt(int $idUser): ?Appointment {

        // Si la conexión PDO es correcta, se realiza la consulta
        if ($this->pdo) {

            $row = null;

            try {
                $sentence = $this->pdo->prepare(
                    'SELECT apt.id_cita, apt.fecha_cita, apt.motivo_cita
                    FROM citas apt
                    WHERE apt.id_user = :idUser AND apt.fecha_cita > NOW()
                    ORDER BY apt.fecha_cita ASC
                    LIMIT 1'
                );

                $sentence->execute([
                    ':idUser' => $idUser
                ]);

                $row = $sentence->fetch();
            } catch (PDOException $e) {
                return null;
            }

            if ($row !== null && $row !== false) {
                return $this->AppointmentConstruct($row);
            }

        }

        // Si la conexión PDO es incorrecta o falla la consulta a la BBDD, se retorna null
        return null;

    }

    // Se define el método 'searchByIdAppointment()', que obtendrá los datos de una cita a través de su id, si dicha cita corresponde al usuario que ha iniciado la sesión y la fecha y la hora aún no han pasado
    public function searchByIdAppointment(int $idAppointment, int $idUser): ?Appointment {

        if ($this->pdo) {

            $row = null;

            try {
                $sentence = $this->pdo->prepare(
                    'SELECT apt.id_cita, apt.fecha_cita, apt.motivo_cita
                    FROM citas apt
                    WHERE apt.id_user = :idUser AND apt.id_cita = :idAppointment AND apt.fecha_cita > "' . date('Y-m-d H:i:s') . '"'
                );

                $sentence->execute([
                    ':idUser' => $idUser,
                    ':idAppointment' => $idAppointment
                ]);

                $row = $sentence->fetch();
            } catch (PDOException $e) {
                return null;
            }

            if ($row === null || $row === false) {
                return null;
            }

            return $this->AppointmentConstruct($row);

        }

        return null;
    }

    // Se define el método 'searchByDateTime()', que obtendrá los datos de una cita que coincida con la fecha y hora pasadas en el parámetro, entre las citas correspondientes al usuario que ha iniciado la sesión
    public function searchByDateTime(string $dateTime, int $idAppointment, int $idUser): ?Appointment {

        if ($this->pdo) {

            $row = null;

            try {
                $sentence = $this->pdo->prepare(
                    'SELECT apt.id_cita, apt.fecha_cita, apt.motivo_cita
                    FROM citas apt
                    WHERE apt.id_user = :idUser
                        AND apt.id_cita <> :idAppointment
                        AND apt.fecha_cita = :dateTimeApt'
                );

                $sentence->execute([
                    ':idUser' => $idUser,
                    ':idAppointment' => $idAppointment,
                    ':dateTimeApt' => $dateTime
                ]);

                $row = $sentence->fetch();
            } catch (PDOException $e) {
                return null;
            }

            if ($row === null || $row === false) {
                return null;
            }

            return $this->AppointmentConstruct($row);

        }

        return null;
    }

    // Se define el método 'registerAppointment()', que permite registrar una cita
    public function registerAppointment(Appointment $appointment, int $idUser): ?bool {

        if ($this->pdo) {

            try {

                // Se insertan los datos de la cita en la tabla 'citas'
                $sentence = $this->pdo->prepare(
                    'INSERT INTO citas
                        (id_user, fecha_cita, motivo_cita)
                    VALUES
                        (:idUser, :dateTimeApt, :reason)'
                );

                $sentence->execute([
                    ':idUser' => $idUser,
                    ':dateTimeApt' => $appointment->getDate() . ' ' . $appointment->getTime(),
                    ':reason' => $appointment->getReason()
                ]);

                return true;

            } catch (PDOException $e) {
                return null;
            }

        }

        return null;

    }

    // Se define el método 'modifyAppointment()', que permite modificar una cita de la BBDD a partir de su id
    public function modifyAppointment(Appointment $appointment): ?bool {

        if ($this->pdo) {

            try {

                // Se modifican los datos de la cita en la tabla 'citas' a partir del id de la cita
                $sentence = $this->pdo->prepare(
                    'UPDATE citas SET
                        fecha_cita = :dateTimeApt,
                        motivo_cita = :reason
                    WHERE id_cita = :idCita'
                );

                $sentence->execute([
                    ':dateTimeApt' => $appointment->getDate() . ' ' . $appointment->getTime(),
                    ':reason' => $appointment->getReason(),
                    ':idCita' => $appointment->getId()
                ]);

                return true;

            } catch (PDOException $e) {
                return null;
            }

        }

        return null;

    }

    // Se define el método 'deleteAppointment()', que permite eliminar una cita de la BBDD a partir de su id
    public function deleteAppointment(Appointment $appointment): ?bool {

        if ($this->pdo) {

            try {

                $sentence = $this->pdo->prepare(
                    'DELETE FROM citas
                    WHERE id_cita = :idCita'
                );

                $sentence->execute([
                    ':idCita' => $appointment->getId()
                ]);

                return true;

            } catch (PDOException $e) {
                return null;
            }

        }

        return null;

    }

}
