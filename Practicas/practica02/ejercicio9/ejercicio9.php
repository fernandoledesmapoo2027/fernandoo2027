<!DOCTYPE html>
<html lang="es">
<head>
        <meta charset="UTF-8">
        <title>Ejercicio 9</title>
<style>
        body {
                font-family: sans-serif;
                background-color: #F4F7F6;
                padding: 24px;
        }

                .tarjeta {
                border: 2px solid;
                border-radius: 4px;
                padding: 20px;
                font-family: sans-serif;
}   

        .tarjeta h4 { margin-top: 0; }
        .aviso { background-color: #FFF4D6; border-color: #B26A00; }
        .aviso h4 { color: #B26A00; }
        .error { background-color: #FDECEA; border-color: #C0392B; }
        .error h4 { color: #C0392B; }
        .ok { background-color: #E8F5EE; border-color: #167D57; }
        .ok h4 { color: #167D57; }
</style>
</head>
<body>

<div class="tarjeta error" style="width: 300px;">
<h4>Error de conexión</h4>
<p>No hemos podido conectar con el servidor. Inténtalo de nuevo .</p>
<small>Código de error: 503</small>
</div>

</body>
</html>