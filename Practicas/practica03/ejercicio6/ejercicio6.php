<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 6</title>
        <link rel="stylesheet" href="estilos.css">
        <style>
             .caja a { color: #C4620A; }
</style>
</head>
<body>

    <div class="caja">

        <?php
        $titular = " Aprobados: El 90 % de la clase supera la práctica";
        $frase = "Dijo el profe: 'Quien no se equivoca, no aprende'";
        $enlace =  "  https://developer.mozilla.org/es/";

        echo "$titular";
        echo "<p>$frase</p>";
        echo '<p>Don\'t panic</p>';
        echo "<p> Consulta la documentación en MDN Web Docs: <a href=\"https://$enlace\">$enlace</a></p>";

    ?>

</div>

</body>
</html>