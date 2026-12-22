<?php

// introducir dos numeros e inidicar cual de elllos es mayor

$num1 = 10;
$num2 = 20;

$salida='';


if ($num1 > $num2) {
    echo "El numero $num1 es mayor que $num2";
} else {
    echo "El numero $num2 es mayor que $num1";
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
    <h1><?php echo $salida; ?></h1>
</body>
</html>