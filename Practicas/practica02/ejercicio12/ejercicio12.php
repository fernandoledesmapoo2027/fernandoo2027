<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 12</title>
        <link rel="stylesheet" href="estilos.css">
        <style>
                .multa { color: #C0392B; font-size: 1.15em; }
        </style>
</head>
    <body>

    <div class="ficha">

        <?php 
        define("Biblioteca", "Biblioteca Municipal");
        const diasDePrestamo = 15;
        const multaPorDia = 0.50;
        $diasRetraso = 4;
        $diasPrestamo = 15;
        
        $multa = $diasRetraso * multaPorDia;
        
        echo "Biblioteca: " . "<strong>" . Biblioteca . "</strong>" . "<br>";
        echo "Días de préstamo: " . "<strong>" . diasDePrestamo . "</strong>" . "<br>";
        echo "Multa por día: " . "<strong>" . multaPorDia . "€</strong>" . "<br>";
        echo "Días de retraso: " . "<strong>" . $diasRetraso . "</strong>" . "<br>";
        echo "Multa: " . "<strong>" . $multa . "€</strong>" . "<br>";
        echo "<br>";
        
        echo "<p class='multa'>¡No olvides devolver a tiempo tus libros!</p>";

        ?>

</div>

</body>
</html>