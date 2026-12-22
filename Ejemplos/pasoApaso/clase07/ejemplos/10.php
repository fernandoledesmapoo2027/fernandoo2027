
<?php
// es para arrancar sesión
session_start();

// probar si existe el array registro
if (!isset($_SESSION['registro'])) {
    $_SESSION['registro'] = [];
}

// comprobamos que  botón se ha pulsado
if (isset($_GET ['boton'])) {

    // BOTÓN AÑADIR
    if ($_GET['boton'] == 'añadir') {

        $nombre = $_GET ['nombre'];
        $edad = $_GET['edad'];
        $correo = $_GET ['correo'];

        $_SESSION['registro'][] = [
            'nombre' => $nombre,
            'edad' => $edad,
            'correo' => $correo
        ];
    }

    // BOTÓN BORRAR
    if ($_GET['boton'] == 'borrar') {
        $_SESSION['registro'] = [];
    }
}

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de usuarios</title>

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
            padding: 10px;
            text-align: center;
            border: 2px solid #ccc;
        }
    </style>
</head>

<body>

    <form method="post">

        <div class="form-group">
            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" id="nombre" required>
        </div>

        <div class="form-group">
            <label for="edad">Edad</label>
            <input type="number" name="edad" min="0" max="120" step="1" id="edad" required>
        </div>

        <div class="form-group">
            <label for="correo">Correo electrónico</label>
            <input type="email" name="correo" id="correo" required>
        </div>

        <div class="form-group">

            <button type="submit" name="boton" value="añadir">
                Añadir
            </button>

            <button type="submit" name="boton" value="borrar">
                Borrar
            </button>
            <button type="submit" name="boton" value="vaciar">
                Vaciar
            </button>

        </div>

    </form>

    <table>

        <tr>
            <th>Nombre</th>
            <th>Edad</th>
            <th>Correo</th>
        </tr>

        <?php

        // Recorrer todos los registros guardados en la sesión

        foreach ($_SESSION['registro'] as $registro) {

            echo "<tr>";

            echo "<td>" . htmlspecialchars($registro['nombre']) . "</td>";

            echo "<td>" . htmlspecialchars($registro['edad']) . "</td>";

            echo "<td>" . htmlspecialchars($registro['correo']) . "</td>";

            echo "</tr>";
        }

        ?>

    </table>

</body>
</html>
