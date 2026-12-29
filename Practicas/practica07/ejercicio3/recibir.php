<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Resultado del rectángulo</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>

    <div class="caja">
        <h3 class="titulo">Vuestro rectángulo</h3>

        <p class="resultado">
            <?php
            $base = $_GET['base'];
            $altura = $_GET['altura'];

            echo "Base: $base cm y Altura: $altura cm";
            ?>
        </p>

        <p class="resultado">
            <?php
            $area = $base * $altura;

            echo "Área: $area cm²";
            ?>
        </p>

        <p class="resultado">
            <?php
            $perimetro = 2 * ($base + $altura);

            echo "Perímetro: $perimetro cm";
            ?>
        </p>
    </div>

</body>

</html>
