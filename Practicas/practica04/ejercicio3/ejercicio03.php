<!DOCTYPE html>
        <html lang="es">
        <head>
        <meta charset="UTF-8">
                        <title>Ejercicio 3</title>
                        <link rel="stylesheet" href="estilos.css">
                <style>
                        .caja { border-color: #1F5FAE; }
                        .titulo { color: #1F5FAE; }
                </style>
</head>
                <body>

                <div class="caja">

                <h3 class="titulo">Calificación final</h3>

        <?php

        $nota = 7.2;
        $asistencias = 90;


        if ($asistencias < 80) {
         $resultado = "Sin derecho a evaluación";
        $clase = "ko";
                }
        elseif ($nota >= 9) {
        $resultado = "Sobresaliente";
        $clase = "ok";
                }
        elseif ($nota >= 7) {
        $resultado = "Notable";
         $clase = "ok";
        }
        elseif ($nota >= 5) {
        $resultado = "Aprobado";
        $clase = "aviso";
        }
                else {
        $resultado = "Suspenso";
        $clase = "ko";
                }

        echo "<p class='$clase'>$resultado</p>";

        ?>

        </div>

</body>
</html>