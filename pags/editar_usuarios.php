<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== 'Admin') {
    header('Location: login.php');
    exit();
}

$archivo = '../usuarios.txt';
$lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nuevo_usuario = $_POST['usuario'];
    $nueva_pass = $_POST['password'];
    
    $lineas[$id] = $nuevo_usuario . "," . $nueva_pass;
    
    file_put_contents($archivo, implode("\n", $lineas));
    
    // Volvemos a la tabla
    header("Location: gestion_usuarios.php");
    exit();
}

$datos = explode(",", $lineas[$id]);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
</head>
<body>
    <h2>Editar Usuario</h2>
    
    <form method="POST">
        Usuario: 
        <input type="text" name="usuario" value="<?php echo $datos[0]; ?>"><br><br>
        
        Contraseña: 
        <input type="text" name="password" value="<?php echo $datos[1]; ?>"><br><br>
        
        <button type="submit">Guardar Cambios</button>
        <a href="gestion_usuarios.php">Cancelar</a>
    </form>
</body>
</html>