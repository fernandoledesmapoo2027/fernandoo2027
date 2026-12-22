<?php


// 1)Crear una variable e inicializarla en 0.
// 2)Crear una variable para asiganarle una salida 
// 3)Pedir un número por teclado. (SIMULARLO, utilizando la función random_int (1, 9))
// 4) Comprobar si el día introducido es 1, 2, 3, 4 ,5, 6 o 7.
// 5)Mostrar el día introducidoy el día en texto


 //declarar e inicializar
 $numero= 0;
 $salidas= '';

 //entradas
 $numero= random_int(1,10);

 //procesamiento
 
$salidas= match($numero)  {
  
    1 => 'Lunes' ,
    2=> 'Martes',
    3=> 'Miercoles' ,
    4=> 'Jueves',
    5=> 'Viernes',
    6=> 'Sabado' ,
    7=>'Domingo',
    default => 'No es un día de la semana'

}; 
?>
<ul>
 <li>Numero introducido:<?= $numero ?>  </li>
 <li>Salida: <?= $salidas ?>  </li>

</ul>