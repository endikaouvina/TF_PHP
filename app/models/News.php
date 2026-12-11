<?php

// Se desactiva la conversión automática de tipos de variables
declare(strict_types=1);

// Se define la entidad 'News'
class News {

    // Se definen las propiedades que describirán una noticia
    private ?int $idNews;
    private string $title;
    private string $image;
    private string $text;
    private string $dateTime;
    private int $idUser;
    private ?string $userName;

    // Se define el método constructor
    public function __construct(
        ?int $idNews,
        string $title,
        string $image,
        string $text,
        string $dateTime,
        int $idUser,
        ?string $userName
    ) {
        $this->idNews = $idNews;
        $this->title = $title;
        $this->image = $image;
        $this->text = $text;
        $this->dateTime = $dateTime;
        $this->idUser = $idUser;
        $this->userName = $userName;
    }

    // GETTERS: Métodos para consultar el valor las propiedades
    public function getIdNews(): ?int {
        return $this->idNews;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getImage(): string {
        return $this->image;
    }

    public function getText(): string {
        return $this->text;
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

    public function getIdUser(): int {
        return $this->idUser;
    }

    public function getUserName(): ?string {
        return $this->userName;
    }

    // SETTERS: Métodos para modificar el valor de las propiedades
    public function setTitle(string $title): void {
        $this->title = $title;
    }

    public function setImage(string $image): void {
        $this->image = $image;
    }

    public function setText(string $text): void {
        $this->text = $text;
    }

}
