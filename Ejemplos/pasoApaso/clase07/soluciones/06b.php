<?php

$datos = [
    [
        'Nombre' => 'Lucia',
        'Curso' => 'PHP',
        'Nota' => 8,
        'Aprobado' => true,
        'Comentario' => 'Excelente trabajo 😊'

    ],
    [
        'Nombre' => 'Juan',
        'Curso' => 'PHP',
        'Nota' => 7,
        'Aprobado' => false,
        'Comentario' => 'Necesita mejorar 🤬'
    ],
    [
        'Nombre' => 'Maria',
        'Curso' => 'PHP',
        'Nota' => 9,
        'Aprobado' => true,
        'Comentario' => 'Sobresaliente 🎉'
    ]
];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table {
            border-collapse: collapse;
            width: 80%;
            margin: 20px auto;
        }

        th {
            background-color: #1a1a1a;
            color: white;
            padding: 10px;
            font-weight: bold;
            text-align: center;
            font-family: Arial, sans-serif;

        }

        td {
          
            border: 2px solid #1a1a1a;    
            padding: 9PX;
            text-align: center;


            font-family: Arial, sans-serif;

        }
    </style>
</head>

<body>
    <table>
        <thead>
            <tr>
                <?php
                foreach (array_keys($datos[0]) as $clave) {
                    echo "<th>$clave</th>";
                }
                ?>
              
                
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($datos as $registro) {
                echo "<tr>";
                foreach ($registro as $valor) {
                    

                    echo "<td>";
                    if (is_bool($valor)) {
                        echo $valor ? '✓✓' : '❌ ';
                    } else {
                        echo $valor;
                    }
                    echo "</td>";
                }
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>

</html>