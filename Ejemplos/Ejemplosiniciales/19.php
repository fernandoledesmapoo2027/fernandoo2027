<?php
//entradas
$dia = random_int(1,9);

//procesamiento
switch ($dia) {
    case 1:
    $salida = "Lunes";
        break;
    case 2:
    $salida = "Martes";
        break;
    case 3:
 $salida ="Miercoles";
        break;
    case 4:
$salida = "Jueves";
        break;
    case 5:
    $salida = "Viernes";
        break;
    case 6:
    $salida = "Sabado";
        break;
    case 7:
    $salida ="Domingo";
        break;  //romper algo de un bucle

    default:
        $salida = "No es un dia de la semana";
        break;

}


?>

<ul>
    <li> $salida=<? echo $salida ?> </li>
</ul>
