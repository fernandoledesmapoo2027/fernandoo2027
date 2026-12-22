<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 6</title>
        <link rel="stylesheet" href="estilos.css">
        <style>
        .ficha strong { color: #1F5FAE; }
        </style>
</head>
<body>

            <div class="ficha">
           <h3> Pista Circular </h3>


            <?php 
            //Una pista de atletismo circular tiene 25 m de radio.
            //Tenéis que calcular su perímetro, su área y lo que recorre un atleta en 3 vueltas.
            //Cómo hacerlo lo decidís vosotros.
            const PI = 3.14159265;
            $radio = 25;
            $perimetro = 2 * PI * $radio;
            $area = PI * ($radio ** 2);
            $vueltas = 3;
            $recorrido = $perimetro * $vueltas;
            
            echo "<p>Perímetro:<strong> $perimetro m</strong></p>";
            echo "<p>Área: <strong>$area m²</strong></p>";
            echo "<p>Recorrido en 3 vueltas: <strong>$recorrido m</strong></p>";
            
            
            
            ?>



</div>

</body>
</html>