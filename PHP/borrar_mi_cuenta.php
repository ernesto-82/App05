<?php
session_start();

// 1. Comprobar que está logueado
if (!isset($_SESSION['usuario'])) {
    header('Location: ../pages/login.php');
    exit();
}

$usuario_actual = $_SESSION['usuario'];
$archivo = '../usuarios.txt';

$lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$nuevas_lineas = [];

foreach ($lineas as $linea) {
    $datos = explode(",", $linea);
    if ($datos[0] !== $usuario_actual) {
        $nuevas_lineas[] = $linea; 
    }
}

file_put_contents($archivo, implode("\n", $nuevas_lineas));

session_destroy();

header('Location: ../index.php');
exit();
?>