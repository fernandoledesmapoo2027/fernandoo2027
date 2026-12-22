<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 5</title>
        <link rel="stylesheet" href="estilos.css">
</head>
<body>

    <div class="caja">
        <h3 class="titulo">Cuota del gimnasio</h3>
                <table class="tabla">
                <tr><th>Dato</th><th>Valor</th></tr>
                <tr><td>Socio</td><td>Carlos Pérez</td></tr>
                <tr><td>Plan</td><td>premium</td></tr>
                <tr><td>Cuota base</td><td class="num">45,00 €</td></tr>
                <tr><td>Descuento</td><td class="num">10 %</td></tr>
                <tr><td>Total a pagar</td><td class="num">40,50 €</td></tr>
                </table>
                <p class="ok">Descuento del 10 % aplicado</p>
        </div>

</body>
</html>



    <?php
    $socio = "Carlos Pérez";
    $plan = "premium";
    $esAntiguo = false;
    $edad = 67;
     
  switch ($plan) {
    case 'basico':
        $cuota = 25;
        break;
    case 'premium':
        $cuota = 45;
        break;
 
    default:
        $cuota = 60;
        break;
  }

     $descuento = $esAntiguo || $edad >= 65 ? 10 : 0;
    $total = $cuota - ($cuota * $descuento / 100);
    $clase = $descuento > 0 ? "ok" : "Aviso";
//Si hay descuento: "Descuento del 10 % aplicado", pero el número debe salir de la variable $descuento.

//Si no hay descuento: "Sin descuento".

  $descuentoMensaje = $descuento > 0 ? "Descuento del {$descuento} % aplicado" : "Sin descuento";

?>
