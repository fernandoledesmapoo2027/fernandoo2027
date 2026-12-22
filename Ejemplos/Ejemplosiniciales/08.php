<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 08 - Formulario</title>
    <link rel="stylesheet" href="08.css"
</head>
   
<body>
   
    <div class="card">

        <p class="subtitle">Completa el formulario </p>

        <form action="09.php" method="GET">
                <div class="form-group">
                <label for="nombre">Nombre Completo</label>
                <input type="text" id="nombre" name="nombre" placeholder="Ej.  Fernando Ledesma " required>
                </div>

                <div class="form-group">
                <label for="población">Población</label>
                <input type="text" id="población" name="poblacion" placeholder="Ej.  Santander" required>
                </div>

                <div class="form-group">
                <label for="edad">Edad</label>
                <input type="number" id="edad" name="edad" min="1" max="120" placeholder="Ej.  30" required>
                </div>

            <button type="submit" class="btn-submit" name="enviar">Enviar Datos</button>
            

        </form>
    </div>
</body>
</html>