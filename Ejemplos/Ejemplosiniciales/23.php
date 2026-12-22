<?php
$dias=[
    'Lunes',
    'Martes',
];
$meses=array(
    'Enero',
    'Febrero',
    'Marzo',
);

array_push($meses, 'Abril ', 'Mayo') ;



;
$notas=[    
 1 => 'aprobado',
 2 => 'suspenso',
] ;
// testear el contenido
var_dump('dias',$dias);
var_dump('meses',$meses);
var_dump('notas', $notas);

?>
<ul>
    <li>Primera posicion en dias <?=    $dias[0] ?></li>
    <li>El elemento que esta en la segunda posicion en el mes <?=   $meses[1] ?></li>


</ul>

