<?php
//Generar velocidad Aleatoria

$velocidad = random_int(80, 180);
// variable para el mensaje
$mensajeSancion = "";
//$velocidad = 120; lo saco de comentario y me muestra la máxima velocidad permitida.

if ($velocidad > 120) {
    $mensajeSancion = " Exceso de velocidad: Multa en camino.";
} elseif ($velocidad < 120) {
    $mensajeSancion = "velocidad permitida.";
} else {
     $mensajeSancion = "velocidad maxima permitida.";
}
?>
<ul>
    <li>Velocidad:<?=   $velocidad ?> km/h</li>
    <li>Mensaje: <?=   $mensajeSancion ?></li>
</ul>




