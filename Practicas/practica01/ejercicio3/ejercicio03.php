<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Ejercicio 3</title>
<link rel="stylesheet" href="estilos.css">
<style>
titulo { color: #1F5FAE; }
.caja { border-color: #1F5FAE; }
</style>
</head>
<body>


<div class="caja">
<h3 class="titulo">Mi carnet de alumno</h3>

<p class="desde-html">Carnet generado con HTML y PHP</p>

<div class="desde-php">
<?php
$alumno = "Marta";
echo "Alumno: ", $alumno, "<br>";
print "Curso: PHP";
?>
</div>

<h4 class="segunda">Mis horas</h4>

<div class="desde-php">
<?php echo "Dedicacion: 40 horas" ?>
</div>
</div>

</body>
</html>
