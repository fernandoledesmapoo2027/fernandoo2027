<?php
session_start();

if (!isset($_SESSION['contador'])) {
    $_SESSION['contador'] = [];
}

$_SESSION['datos'][] = $_GET;
var_dump($_SESSION);

?>