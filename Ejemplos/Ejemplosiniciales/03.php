<?php   
// crear variable y asiganr valor 
$nombre = "Fernando " ;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Mi primera página en PHP</h1> 
    <!-- impresion larga -->
     <p>
        Hoy es <?php echo date("d/m/Y"); ?>

     </p>
     <!--impresion corta  -->

     
     Hoy es <?=  date("d/m/Y") ;  ?>  </p>

    <div>
        <?=  "{$nombre}s" ?>
    </div>

</body>
</html>