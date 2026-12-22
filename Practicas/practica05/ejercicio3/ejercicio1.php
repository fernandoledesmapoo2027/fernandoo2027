<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 3</title>
        <link rel="stylesheet" href="estilos.css">
        <style>
                .titulo { color: #1F5FAE; }
                .caja { border-color: #1F5FAE; }
        </style>
    </head>
        <body>

        <?php

        const IVA = 0.21;
        $cantidadPortatiles = 2;
        $cantidadRatones = 5;
        $cantidadMonitores = 2;
        $precioPortatil = 719.25;
        $precioRaton = 28.75;
        $precioMonitor = 149.50;

        //calcular el importe de cada producto.
        $importePortatiles = $cantidadPortatiles * $precioPortatil;
        $importeRatones = $cantidadRatones * $precioRaton;
        $importeMonitores = $cantidadMonitores * $precioMonitor;

         //calcular el subtotal
         $subtotal = $importePortatiles + $importeRatones + $importeMonitores;

        // aplicar el descuento
        $descuento = $subtotal > 1000 ? $subtotal * 0.10 : 0;

        //calcular cuanto es el importe del descuento;
        $importeDescuento = $subtotal * $descuento;

        //calcular la base imponible
        $baseImponible = $subtotal - $importeDescuento;

        //calcular el IVA
        $importeIVA = $baseImponible * (IVA / 100);

        //calcular el total
        $total = $baseImponible + $importeIVA;






        ?>

            <div class="caja">
                <h3 class="titulo">Presupuesto de material informático</h3>
                    <table class="tabla">
                    <tr><th>Concepto</th><th>Importe</th></tr>
                    <tr><td>Portátiles</td><td class="num">2 ud .</td></tr>
                    <tr><td>Ratones</td><td class="num">5 ud .</td></tr>
                    <tr><td>Monitores</td><td class="num">2 ud .</td></tr>
                    <tr><td>Subtotal</td><td class="num">1.438,50 €</td></tr>
                    <tr><td>Descuento</td><td class="num">-143,85 €</td></tr>
                    <tr><td>Base imponible</td><td class="num">1.294,65 €</td></tr>
                    <tr><td>IVA (21 %)</td><td class="num">271,88 €</td></tr>
                    <tr><td>Total</td><td class="num">1.566,53 €</td></tr>
                </table>
            </div>

        </body>
</html>