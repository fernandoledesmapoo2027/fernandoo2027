<?php

$dias=[
    'Lunes',
    'Martes',
    'Miercoles',
    'Jueves',
    'Viernes',
    'Sabado',
    'Domingo'
  
];

// conocer la longtud del array
$longitud=count($dias);
var_dump($longitud);

$salida = '';
for ($c=0; $c<$longitud; $c++) { 
     echo "<div>{$dias[$c]}</div>";
}

?>
<div>
    <? $salida; ?>
</div>