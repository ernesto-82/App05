<?php
session_start();

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

$usuario_actual = $_SESSION['usuario'];
$archivo = '../usuarios.txt';

$lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
$mis_datos = null;

foreach ($lineas as $linea) {
    $datos = explode(",", $linea);
    // Si el nombre coincide con el de la sesión, guardamos sus datos
    if ($datos[0] === $usuario_actual) {
        $mis_datos = $datos;
        break; 
    }
}
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light">

    <div class="container mt-5">
        <div class="card border-info card-glow mb-4 mx-auto" style="max-width: 500px;">
            <div class="card-header bg-info text-dark text-center">
                <h3>Mi Perfil</h3>
            </div>
            <div class="card-body">
                <?php if ($mis_datos): ?>
                    <p><strong>Nombre de usuario:</strong> <?= htmlspecialchars($mis_datos[0]) ?></p>
                    <p><strong>Contraseña:</strong> <?= htmlspecialchars($mis_datos[1]) ?></p>
                    
                    <hr>
                    
                    <a href="../PHP/borrar_mi_cuenta.php" class="btn btn-danger w-100" 
                       onclick="return confirm('¡ATENCIÓN! ¿Seguro que quieres borrar tu cuenta para siempre?');">
                       Borrar mi cuenta
                    </a>
                <?php else: ?>
                    <p class="text-danger">Error: No se han encontrado tus datos en el sistema.</p>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="text-center">
            <a href="../index.php" class="btn btn-outline-light">Volver al inicio</a>
        </div>
    </div>

</body>
</html>