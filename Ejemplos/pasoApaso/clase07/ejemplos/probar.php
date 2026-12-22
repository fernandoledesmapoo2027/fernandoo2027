<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Formulario y tabla de datos</title>
<style>
  table { border-collapse: collapse; width: 300px; margin-top: 10px; }
  th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
  th { background-color: #f2f2f2; }
  input, button { padding: 5px; margin: 5px 0; }
</style>
</head>
<body>

<h2>Formulario de registro</h2>
<form id="miFormulario">
  <label>Nombre:</label>
  <input type="text" id="nombre" required>
  
  <label>Edad:</label>
  <input type="number" id="edad" required>
  
  <label>Correo electrónico:</label>
  <input type="email" id="correo" required>
  
  <button type="button" onclick="añadirDatos()">Añadir</button>
  <button type="button" onclick="borrarDatos()">Borrar datos</button>
</form>

<table id="tablaDatos">
  <thead>
    <tr>
      <th>Nombre</th>
      <th>Edad</th>
      <th>Correo</th>
    </tr>
  </thead>
  <tbody>
    <!-- Aquí se insertarán los datos -->
  </tbody>
</table>



</body>
</html>
