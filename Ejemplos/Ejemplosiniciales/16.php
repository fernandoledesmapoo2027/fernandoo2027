<?php
/* 
Calculo la nota de forma aleatoriaQ
Quiero que me indique la nota con texto siguiendo los sguentes criterios
nota<5: suspenso
nota es mayor o igual a 5 y menor que 6: aprobado
nota es mayor o igual a 6 y menor que 7: bien
nota es mayor o igual que 7 y menor que 9: notable
nota es mayor o igual que 9 y menor o igual que 10: sobresaliente
Mostrar la nota con numero y la nota con texto

*/
// CONSTANTES de funcionamiento
const MINIMO = 0;
const MAXIMO = 10;

// declarar e inicializar variables
$nota = 0 ; // variable para almacenar la nota
$mensaje = " ";  // variable para almacenar el resultado en modo texto

// Simular la entrada de datos en nota mediante la funcion ramdom_int(MINIMO, MAXIMO).
$nota = random_int(MINIMO, MAXIMO);

// Comprobar mediante IF-ELSE si la nota es menor que 5.
if ($nota < 5) {
    $mensaje = "suspenso";
} elseif ($nota >= 5 && $nota < 6) {
    $mensaje = "aprobado";
} elseif ($nota >= 6 && $nota < 7) {
    $mensaje = "bien";
} elseif ($nota >= 7 && $nota < 9) {
    $mensaje = "notable";
} else {
    $mensaje = "sobresaliente";
}



?>
<ul>
    <li>Nota: <?php echo $nota; ?></li>
    <li>Resultado: <?php echo $mensaje; ?></li>
</ul>

