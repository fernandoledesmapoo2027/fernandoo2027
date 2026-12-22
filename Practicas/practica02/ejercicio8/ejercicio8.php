
<?php
$ancho = 420;
$colorFondo = "#FFF4D6";
$colorBorde = "#B26A00";
$texto = "La práctica 02 se entrega el viernes.";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ejercicio 8</title>
    <link rel="stylesheet" href="estilos.css">
</head>
    <body>

    <div class="tarjeta aviso" style="width: <?= $ancho ?>px; background-color: <?= $colorFondo ?>; border-color: <?= $colorBorde ?>;">
        <h4>Aviso importante</h4>
        <p><?= $texto ?></p>
        <small>Ancho asignado: <?= $ancho ?> píxeles</small>
    <?php
    $tipo = "Aviso importante";
    $mensaje = "Este es un mensaje de aviso";

    ?>



    </div>

</body>
</html>