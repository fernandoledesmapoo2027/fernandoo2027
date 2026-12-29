<! DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <title>Recibir pedido</title>
        <link rel="stylesheet" href="estilos.css">
    </head>

    <body>

        <div class="caja">
            <h3 class="titulo">Resumen del pedido</h3>

            <p class="resultado">
                <?php
                $producto = htmlspecialchars($_GET['producto']);
                $producto = $_GET['producto'];
                $unidades = $_GET['unidades'];
                $precio = $_GET['precio'];
                 
                  echo "Has pedido " . $unidades . " unidades de <b>" . $producto . "</b>";
                  
                  ?>
            </p>
            <p class="resultado">
                <?php
                 $total = $unidades * $precio;

                 echo number_format(1234.5, 2, ',', '.');
                
                ?>
            </p>
        </div>

    </body>

    </html>