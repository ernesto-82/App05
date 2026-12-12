<?php
session_start();
echo "<h1>Contenido de la sesión:</h1>";
echo "<pre>";
var_dump($_SESSION);
echo "</pre>";
echo "<a href='../pags/cambio_password.php'>Ir a la página de login</a>";
?>