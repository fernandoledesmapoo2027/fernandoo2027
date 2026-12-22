<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="stylejercicio2.css">
</head>
<body>
    
</body>
</html>
<?php
// ==========================================
// Práctica 01 - Ejercicio 2: Observar comillas
// ==========================================
$nombre = "Ramon Abramo";
$curso = "PHP y Programación orientada a objetos";
$dias = 3;
//print "y esto con print";

// 1. Con comillas dobles: interpola la variable automáticamente
echo "Hola, mi nombre es $nombre y soy el profesor del curso.<br>";
// 2. Con comillas simples: NO interpreta la variable (sale literal)
//(fijaos que no sale el nombre real)
echo "Hola, mi nombre es $nombre <br>";
// 3. Anidando comillas distintas paranombres con comillas
echo "El profesor dijo: 'Bienvenidos a ALPE Formación'<br>";
echo "El $curso se llama Desarrollo Web Backend<br>";
?>