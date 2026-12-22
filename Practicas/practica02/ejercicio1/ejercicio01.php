<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 1</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
 
<div class="ficha">
<?php
$nombre= "Laura Garcia"; 
$edad= "28";
$estatura ="1.72"; //metros
$matriculado= "true"; 


echo " <h3>Ficha del Alumno </h3> </> ";
echo "Nombre: <strong>$nombre</strong><br>";
echo "Edad: <strong> $edad   años </strong> <br>";
echo "Estatura: <strong>$estatura </strong> <strong> m. </strong><br>";
echo "Estado de matrícula:   " . ($matriculado ?   "<strong>Activo en ALPE</strong>" : "<strong>Bajatemporal</strong>")  . "<br>";
echo '</div>';
 $vista = "";

 ?>
 </body>
 </html>


