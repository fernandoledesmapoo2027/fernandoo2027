<?php
// ==========================================
// Curso de PHP - Ramón Abramo | ALPE Formación
// Práctica 01 - Ejercicio 1: Transcribir y observar
// ==========================================
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Práctica 1 - Ejercicio 1</title>
    <style> 
     body {
         font-family: sans-serif;
         background-color: #F4F7F6;
         padding: 24px;
     }
     .caja  {
          width: 420px;
          background-color: #FFFFFF;
          border: 2px solid #167D57;
          border-radius: 8px;
          padding: 16px;
          font-family: sans-serif; 
        
      }
      .titulo { margin-top: 0; color: #167D57; }
      .caja p { margin: 8px 0; }
      .desde-html { color: #1F5FAE; }
      .desde-php { color: #167D57;font-weight: bold; }
      .segunda { margin: 16px 0 8px; }
          
</style>
</head>

<body> 

    <div class="caja">

    <h3 class="titulo">Mi primera página con PHP</h3>

    <p class="desde-html"> Es texto escrito directamente en HTML</p>

    <div class="desde-php">

        <?php echo 'Es texto escrito directamente en PHP.'; ?>

    </div>

        <h4 class="segunda">Segunda parte</h4>

        <div class="desde-php">
            <?php echo 'Segunda parte'; ?>
        </div>

    </div>
 
</body>
</html>