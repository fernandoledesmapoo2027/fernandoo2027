<?php   

// establecemos la conexión con servidor de mysql
$conexion= mysqli_connect('localhost','root','', ); //$conexion= mysqli_connect('localhost','root','', 'curso_web' );

// cambiar la base de datos activa
mysqli_select_db($conexion, 'curso_web');
// colocando mi consulta
$consulta='select * from alumnos';

// ejecutando la consulta sobre la conexión

$resultado= mysqli_query($conexion, $consulta); //donde esta la consulta, se hace eso, se conecta a la base de datos.

//obteniendo todos los registros
$alumnos = mysqli_fetch_all($resultado, MYSQLI_ASSOC);
