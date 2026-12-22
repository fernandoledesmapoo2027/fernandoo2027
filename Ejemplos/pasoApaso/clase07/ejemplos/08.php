<?php
$registro = [];  // no es necesario inicializarlo, Lo estoy declarando para que sea más claro(almacena los datos del formulario).



if (isset($_GET['boton'])) {
    $registro = $_GET;
}
if (empty($registro)) {
    $vista = '08formulario.php';
} else {
    $vista = '08lista.php';
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="get">
        <div>
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre">
        </div>
        <div>
            <label for="apellido">Apellido</label>
            <input type="text" name="apellido" id="apellido">
        </div>
        <div>
            <button type="submit" name="boton">EnviaR</button>
        </div>
    </form>
   <?php 
    if (!empty($registro)) {
        include '08formulario.php';  //para incluir el archivo con el formulario
     echo "No hay datos";   
    } else {
        include '08lista.php';  //para incluir el archivo con la lista
    }
        
        ?>
    <table>
        <tr>
            <th>Nombre</th>
            <th>Apellido</th>
        </tr>
        <tr>
            <?php
            foreach ($registro as $valor) {
                echo "<td>$valor</td>";
            }
            ?>
        </tr>
    </table>
</body>

</html>