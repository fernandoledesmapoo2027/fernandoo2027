<?php

$datos = [
    [
        'nombre' => 'Lucia',
        'curso' => 'PHP',
        'nota' => 8
    ],
    [
        'nombre' => 'Juan',
        'curso' => 'PHP',
        'nota' => 7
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
            width: 100%;
            margin: 20px auto;
        }

        th {
            background-color: #eaf4ff;
            padding: 10px;
            text-align: center;
            font-weight: bold;
            font-size: 1.2em;
            
            
            
        }
        
        td {
            border: 2px solid black;
            padding: 8px;
            color: #338933;
        }
       
    </style>
</head>

<body>
    <table>
        <thead>
            <tr>

                <th>Nombre</th>
                <th>Curso</th>
                <th>Nota</th>

            </tr>

        </thead>

        <tbody>
        
                <tr>
            <td><?php echo $datos[0]['nombre']; ?></td>
            <td><?php echo $datos[0]['curso']; ?></td>
            <td><?php echo $datos[0]['nota']; ?></td>

                </tr>

                 <tr>
            <td><?php echo $datos[1]['nombre']; ?></td>
            <td><?php echo $datos[1]['curso']; ?></td>
            <td><?php echo $datos[1]['nota']; ?></td>

                </tr>
           
        </tbody>
    </table>
</body>

</html>