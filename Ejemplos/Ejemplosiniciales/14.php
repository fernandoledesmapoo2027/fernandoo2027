<?php

$numero=mt_rand(-2, 12);
$salida = "";

//comprobar si el numero es mayor que 0 
//si el numero es mayor o igual  que 0 indicadlo con un mensaje
//y si el numero es menor que 0 colocar un mensaje indicandolo 
//var_dump($numero) ; //para ver el tipo de dato

if ($numero >= 0) {
   
    $salida .= "El numero es mayor que 0";
} else {
   
    $salida .= "El numero es menor que 0";
}

echo "<hr>" ;
?>
<?= $salida ?>
<hr