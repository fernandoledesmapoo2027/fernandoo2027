<?php   
//vamos a crear un array enumerado de arrays asociativos

$alumnos = [
    [
        "nombre" => "Ana",    // $alumnos[0]['nombre']
        "edad" => 20,
        "curso" => "PHP"
    ],
    [
        "nombre" => "Juan",    // $alumnos[1]['nombre']
        "edad" => 22,
        "curso" => "JavaScript"
    ],
    [  "nombre" => "Pedro",    // $alumnos[2]['nombre']
        "edad" => 21,
        "curso" => "Python"
    ]

];
     include 'vistaAlumnos.php';
/* ?>
     
<table> 
         
    <tr>    
        <?php   
          //mostrar el array en una tabla 
        //opcion1
       $campos = array_keys ($alumnos[0]); //['nombre','edad','curso']
        foreach ($campos as $campo )  {
                echo "<th>$campo</th>"; 
        }
          //opcion 2
          //$campos = array_keys($alumnos[0]);
          //echo "<th>" . implode("</th><th>", $campos) . "</th>"; 
         //opcion 3
         //foreach ($alumnos[0]  as $campo => $valor) {
          //  echo "<th>$campo</th>";
        // }
        //opcion 4
       //foreach(array_keys($alumnos[0]) as $campo) {
         //  echo "<th>$campo</th>";
         //}
    
     ?>


     </tr>
    
    <?php 
        foreach ($alumnos as $alumno): ?>
             
        <tr>
            <?php foreach ($campos as $campo): ?>
                <td><?php echo $alumno[$campo]; ?></td>
            <?php endforeach; ?>
        </tr>
    <?php endforeach; ?>
     <?php
     // otra forma de hacerlo
    foreach ($alumnos as $alumno) {
        // moviendo por los registros (alumnos)
        echo "<tr>";
        foreach ($alumno as $valor) {
            // mostrandos los datos de cada alumno
            echo "<td>{$valor}</td>";
        }
        echo "</tr>";
    }
    ?>

     </table>  */