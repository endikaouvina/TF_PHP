<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se define la entidad 'Appointment'
class Appointment {

    // Se definen las propiedades que describirán una cita
    private ?int $id;
    private string $dateTime;
    private string $reason;
    private ?string $name;

    // Se define el método constructor
    public function __construct(?int $id, string $dateTime, string $reason, ?string $name = null) {
        $this->id = $id;
        $this->dateTime = $dateTime;
        $this->reason = $reason;
        $this->name = $name;
    }

    // GETTERS: Métodos para consultar el valor de las propiedades
    public function getId(): ?int {
        return $this->id;
    }

    public function getDateTime(): string {
        $dateTime = new DateTime($this->dateTime);

        return $dateTime->format('d/m/Y · H:i');
    }

    public function getDate(): string {
        $dateTime = new DateTime($this->dateTime);

        return $dateTime->format('Y-m-d');
    }

    public function getTime(): string {
        $dateTime = new DateTime($this->dateTime);

        return $dateTime->format('H:i');
    }

    public function getReason(): string {
        return $this->reason;
    }

    public function getName(): string {
        return $this->name;
    }

    // SETTERS: Métodos para modificar el valor de las propiedades
    public function setDate(string $dateTime): void {
        $this->dateTime = $dateTime;
    }

    public function setReason(string $reason): void {
        $this->reason = $reason;
    }
}
