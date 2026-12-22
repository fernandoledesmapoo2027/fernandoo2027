<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ejercicio 4</title>
<link rel="stylesheet" href="stylejercicio4.css">
</head>
<body>

<div class="caja">
<h3 class="titulo">Comillas simples y dobles</h3>

<div class="desde-php">
<?php
// Comillas simples y dobles
// ==========================================
// Práctica 01 - Ejercicio 4: Diagnóstico
// ==========================================
// phpinfo() genera una página web completa con toda la información técnica


$nombre = "Ramón Abramo";
$curso = "PHP y Programación Orientada a Objetos";

// 1. Dobles: PHP sustituye la variable por su valor
echo "Hola, mi nombre es $nombre y soy el profe.    <br>";

// 2. Simples: la variable sale tal cual, sin sustituir
echo 'Hola, mi nombre es $nombre (no sale el nombre)<br>';

// 3. Mezclar comillas: unas dentro de otras
echo "El profesor dijo: 'Bienvenidos a ALPE'<br>";
echo 'El curso se llama "Desarrollo Web"<br>';

// 4. Usar la segunda variable
echo "Estáis en el curso de $curso. <br>";
?>
</div>
</div>

</body>
</html>
