<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 6</title>
    <link rel="stylesheet" href="estilos.css">
    <style>
        titulo {
            color: #1F5FAE;
        }

        .caja {
            border-color: #1F5FAE;
        }
    </style>
</head>

<body>

    <div class="caja">

        <h3 class="titulo">Calculadora de tiempo</h3>

        <?php 
       $segundos = 3725;

        if ($segundos < 0) {
                echo '<p class="error">Error: el número de segundos no puede ser negativo.</p>';
        } else {
          $horas = intdiv($segundos, 3600);
          $restoHoras = $segundos % 3600;
          $minutos = intdiv ($restoHoras, 60);
          $segundosSueltos = $segundos % 60;
           
          echo "<p>Total: {$segundos} segundos</p>" ;
          echo "<p class=\"ok\"> Equivale a {$horas} h {$minutos} m {$segundosSueltos} s</p>";


        }
        
        ?>

    </div>

</body>

</html>