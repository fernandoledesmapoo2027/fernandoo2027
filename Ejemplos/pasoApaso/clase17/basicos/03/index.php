<?php

class Persona
{
    public function __construct(
        public ?string $nombre = null,
        public ?int $edad = null,
        public ?string $email = null
    ) {}
}


// creo un objeto persona colocando como argumentos los datos
$persona1 = new Persona("Juan", 25, "juan@juan.com");
var_dump($persona1);

// creo un objeto persona colocando los atributos con nombre
$persona2 = new Persona(
    email: "maria@maria.com",
    nombre: "Maria",
    edad: 30

);
var_dump($persona2);