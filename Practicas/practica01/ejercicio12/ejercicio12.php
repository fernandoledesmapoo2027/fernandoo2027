<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 12</title>
        <link rel="stylesheet" href="estilos.css">
        <style>
            .titulo { color: #1F5FAE; }
            .caja { border-color: #1F5FAE; }
        </style>
</head>
<body>

        <div class="caja">
            <h3 class="titulo">Otra ficha de servidor</h3>

            <div class="ficha">
                <?php

                $version = PHP_VERSION;
                $familia = PHP_OS_FAMILY;
                $zonaHoraria = date_default_timezone_get();
                $tiempoMaximo = ini_get('max_execution_time');
                $codificacion = ini_get('default_charset');

                ?>
                <p> Versión de PHP: <?= $version ?></p>
                <p> Familia del sistema operativo: <?= $familia ?></p>
                <p> Zona horaria: <?= $zonaHoraria ?></p>
                <p> Tiempo máximo de ejecución: <?= $tiempoMaximo ?></p>
                <p> Codificación: <?= $codificacion ?></p>

            </div>
        </div>

</body>
</html>