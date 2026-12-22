<?php

// arranca la sesion
session_start();

// si no existe la variable contador en la sesion, la inicializa en 0
if (!isset($_SESSION['contador'])) {
    $_SESSION['contador'] = 0;
}

$_SESSION['contador']++;

if ($_SESSION['contador'] > 10) {
    session_destroy();
    echo "Has superado el límite de visitas";
} else {
    echo "Has visitado esta página {$_SESSION['contador']} veces";
}