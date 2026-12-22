<?php

$dias = [
    'Lunes',
    'Martes',
    'Miercoles',
];

foreach ($dias as $indice => $valor) {
    echo "<div>{$valor}</div>" ;
    //otra forma seria echo "<div>{$dias[$indice]}</div>" ;
}
$alumnos = [
    "nombre" => "Ana",
    "edad" => "20",
    "poblacion" => "Santander",
];
 foreach ($alumnos as $campo => $valor) {
    echo "<div>{campo}: {$valor} </div>" ;
 }   

