<?php
class Contacto {
    public function __construct(
        public string $nombre = '',
        public string $apellido = '',
        public string $email = '',
        public string $telefono = ''
    ) {}
}

$agenda = [
    new Contacto("Lucía", "Pérez", "lucia@correo.es"),
    new Contacto("Marcos", "Gil", "marcos@correo.es"),
    new Contacto("Irene", "Ruiz", "irene@correo.es"),
    new Contacto("Pablo", "Gil", "pablo@correo.es"),
];

echo "<h3>SALIDA EN EL NAVEGADOR</h3>";
foreach ($agenda as $contacto) {
    echo $contacto->nombre . " " .
         $contacto->apellido . " - " .
         $contacto->email . "<br>";
}

echo "<hr>";


echo "<h3>SALIDA EN EL NAVEGADOR</h3>";
foreach ($agenda as $contacto) {
    if ($contacto->apellido === "Gil") {
        echo $contacto->nombre . " " .
             $contacto->apellido . "<br>";
    }
}

