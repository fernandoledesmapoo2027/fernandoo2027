<?php

// utilizando solo arrays

$agenda = [
    [
        'nombre' => 'Marcos',
        'apellido' => 'Gil',
        'email' => 'marcos@correo.es',
        'telefono' => '123456789'
    ],
    [
        'nombre' => 'Juan',
        'apellido' => 'Perez',
        'email' => 'juan@correo.es',
        'telefono' => '987654321'
    ]
];

function nombreCompleto(array $contacto)
{
    return "<div>{$contacto['nombre']}  {$contacto['apellido']}</div>";
}

foreach ($agenda as $contacto) {
    echo nombreCompleto($contacto);
}


// utilizando arrays de objetos
class Contacto
{
    public function __construct(
        public string $nombre = '',
        public string $apellido = '',
        public string $email = '',
        public string $telefono = ''
    ) {}

    public function nombreCompleto()
    {
        return "<div>{$this->nombre}  {$this->apellido}</div>";
    }
}

$agenda = [
    new Contacto('Marcos', 'Gil', 'marcos@correo.es', '123456789'),
    new Contacto('Juan', 'Perez', 'juan@correo.es', '987654321')
];


foreach ($agenda as $contacto) {
    echo $contacto->nombreCompleto();
}


$buscar = array_filter(
    $agenda,
    function ($contacto) {
        return $contacto->apellido === 'Gil';
    }
);

var_dump($buscar); // un array con los contacos que se apelliden Gil

$mapeado = array_map(
    function ($contacto) {
        return $contacto->nombreCompleto();
    },
    $buscar
);

var_dump($mapeado); // un array con los nombres completos de los contactos que se apelliden Gil

echo implode('', $mapeado);