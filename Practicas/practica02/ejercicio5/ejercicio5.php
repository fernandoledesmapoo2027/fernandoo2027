<!DOCTYPE html>
<html lang="es">
<head>
            <meta charset="UTF-8">
             <title>Ejercicio 5</title>
            <link rel="stylesheet" href="estilos.css">
            <style>
            .ficha strong { color: #1F5FAE; }
            </style>
        </head>
            <body>

                <div class="ficha">

                <?php 
                define('PI', 3.14159265);
                $radio = 15;
                $diametro = $radio * 2;
                $perimetro = 2 * PI * $radio;
                $area = PI * ($radio ** 2);
                
                echo "<h3>Mi pizza redonda (Radio = $radio cm)</h3>";
                echo "Diametro: <strong>" . number_format($diametro, 2) . " cm</strong><br>";
                echo "Perimetro: <strong>" . number_format($perimetro, 2) . " cm</strong><br>";
                echo "Area: <strong>" . number_format($area, 2) . " cm2</strong><br>";
                ?>

                </div>

            </body>
        </html>