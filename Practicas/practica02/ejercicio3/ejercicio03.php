<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 3</title>
        <link rel="stylesheet" href="estilos.css">
        <style>
        .ficha { border: 2px solid #C4620A; }
        .ficha h3 { color: #C4620A; }
        </style>
</head>
<body>

        <div class="ficha">

        <?php 
        $titulo = "El señor de los anillos.";
        $ano = 2001;
        $nota = 8.5 . " sobre 10";
        $vista = true;
        $estado = "Disponible";

        echo "<h3>Ficha de la película: <br>";
        echo "<strong>$titulo</strong></h3>";
        echo "<p>Año: <strong>$ano</strong></p>";
        echo "<p>Nota: <strong>$nota</strong></p>";
        echo "<p>Estado: <strong>$estado</strong></p>";
        echo "<p>Vista: <strong>" . ($vista ? "Sí" : "No") . "</strong></p>";


     ?>



</div>

</body>
</html>