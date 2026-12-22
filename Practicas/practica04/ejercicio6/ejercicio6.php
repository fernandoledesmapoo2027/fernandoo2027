<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 6</title>
        <link rel="stylesheet" href="estilos.css">
    <style>
    titulo { color: #1F5FAE; }
    </style>
</head>
    <body>

    <div class="caja">

    <?php

    $mes = 11;

    $estacion = match ($mes) {
        12, 1, 2 => "Invierno",
        3, 4, 5 => "Primavera",
        6, 7, 8 => "Verano",
        9, 10, 11 => "Otoño",
        default => "Mes no válido"
    };


    $color = match ($estacion) {
            "Invierno" => "#1F5FAE",
            "Primavera" => "#167D57",
            "Verano" => "#C4620A",
            "Otoño" => "#8A4B1F",
            default => "#B3261E"
        };

    echo "<h3 class='titulo'>La estación del año</h3>";

    echo "<p>El mes $mes pertenece a: 
    <span style='color: $color;'><strong>$estacion</strong></span></p>";

?>


</div>

</body>
</html>