<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== 'Admin') {
    header('Location: ../pages/login.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    if ($id == 0) {
        die("Error: No puedes borrar al administrador principal.");
    }

    $archivo = '../usuarios.txt';
    $lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    unset($lineas[$id]); // Quita esa posición del array
    $lineas = array_values($lineas); // Reordena los números (0, 1, 2...)
    
    file_put_contents($archivo, implode("\n", $lineas));
}

header("Location: ../pages/gestion_usuarios.php");
exit();
?>