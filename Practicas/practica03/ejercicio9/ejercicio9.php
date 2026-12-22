
<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 9</title>
        <link rel="stylesheet" href="estilos.css">
        <style>
            .titulo { color: #1F5FAE; }
         .colorNota { color: "#167D57"; }

        </style>
</head>
<body>

            <div class="caja">
                <h3 style="color: #1F5FAE;">Boletin de Notas</h3>   
                <?php 
                    $nombre = "Laura García";
                    $nota = 8.5;
                    $asignatura = "PHP";
                    $resultado = ($nota >= 5) ? "Aprobado" : "Suspenso";
                ?> 

            <p>
        
            <?php echo $nombre; ?> ha sacado un
            <span class="nota"><?php echo $nota; ?></span>
            en <?php echo $asignatura; ?>.


                </p>

                <p>
                          Resultado: <?php echo $resultado; ?>
                </p>
            

        
             



</div>

</body>
</html>