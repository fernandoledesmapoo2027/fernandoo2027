<?php   
 $colores = [
  'rojo',
  'verde',
  'azul'

 ];

 $colores1 = [...$colores];
 //array_push($colores1, 'negro');
 $colores1= [...$colores1, 'negro'];
 



var_dump($colores);  
 var_dump($colores1);