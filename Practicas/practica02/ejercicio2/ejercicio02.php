<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 2</title>
<style>
        body {
                font-family: sans-serif;
                background-color: #F4F7F6;
                padding: 24px;
        }

    .ficha {
    width: 380px;
    background-color: #FFFFFF;
    border: 2px solid #1F5FAE;
    border-radius: 8px;
    padding: 16px;
}

    .ficha h3 { margin-top: 0; color: #1F5FAE; }
</style>
</head>
<body>

        <div class="ficha">

        <?php 
            $producto = 'teclado mecánico';
            $precio = 49.95;
            $unidades = 12;
            $disponible = true;

            $total = $precio * $unidades;
            

            echo "<h3>Ficha de producto (guiado)</h3>";

            echo "<p> Precio:<strong> $precio €</strong></p>" . "<br>";
            echo "<p> Unidades:<strong> $unidades</strong></p>" . "<br>";
            echo "<p> Disponible:<strong> " . ($disponible ? 'Sí' : 'No') . "</strong></p>" . "<br>";
            echo "<p> Total:<strong> $total €</strong></p>" . "<br>";
        ?>

</div>

</body>
</html>

