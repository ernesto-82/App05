<?php
session_start();
echo "<h1>Datos de la sesión:</h1>";
echo "<pre>";
var_dump($_SESSION);
echo "</pre>";
?>