<?php
 $servidor = "Apache 2.4 (Laragon)" ;
 $versionPHP = phpversion() ;
 $profesor= "Ramon Abramo" ;
 $centro = "Alpe Formación" ;

 ?>

<!DOCTYPE html>
<html lang="en">
<head>

  <meta charset="UTF-8">
    <title>Ficha Técnica del Entorno</title>
    <style>
              table { border-collapse: collapse; width: 380px; font-family: sans-serif; }
        th, td { border: 1px solid #167D57; padding: 8px 12px; }
        th { background: #167D57; color: white; text-align: left; }
        tr:nth-child(even) { background: #F4F7F9; }
    </style>
    
    
</head>
<body>
    <h3>Entorno del desarrollo Web</h3>
<table>
<tr> <th>Parámetros</th> <th>Valor Registrado</th>   </tr>
<tr> <td>Servidor Web </td> <td> <?=    $servidor ?> </td>   </tr>
<tr> <td>Version de PHP </td> <td> <?=   $versionPHP ?> </td>   </tr>
<tr> <td>Profesor </td> <td> <?=   $profesor ?> </td>   </tr>
<tr> <td>Centro de Estudios</td> <td> <?=   $centro ?> </td>   </tr>   

</table>
</body>
</html>

