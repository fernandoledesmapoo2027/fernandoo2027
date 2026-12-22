<?php

//declarar e inicializar 
$alumnos= [];
$numeroElementos = 0;
var_dump($alumnos);
      
$numeroElementos = count($alumnos);
echo "Numero de elementos: {$numeroElementos}<br>";

//entradas

$alumnos['Ana'] = 'rojo';
$alumnos['Juan'] = 'verde';



var_dump($alumnos);

$numeroElementos = count($alumnos);
echo "Numero de elementos: {$numeroElementos}<br>";

//añadir dos nuevos alumnos
//realizo un push (añado al final) directamente

$alumnos =

$numeroElementos = array_push($alumnos, 'Ana', 'Luis');

var_dump($alumnos);

echo "Numero de elementos: {$numeroElementos}<br>";
