<?php
session_start();

if (isset($_SESSION['usuario'])) {
    header('Location: ../index.php');
    exit();
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    if (empty($usuario) || empty($password)) {
        $error = "Por favor, rellena todos los campos.";
    } else {
        $rutaUsuarios = __DIR__ . '/../usuarios.txt';
        
        if (file_exists($rutaUsuarios)) {
            $usuarios = file($rutaUsuarios, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            $loginCorrecto = false;

            foreach ($usuarios as $linea) {
                // Separamos por coma (revisa que tu usuarios.txt tenga "Admin,1234")
                list($userFile, $passFile) = explode(',', $linea);
                
                if (trim($userFile) === $usuario && trim($passFile) === $password) {
                    $loginCorrecto = true;
                    break;
                }
            }

            if ($loginCorrecto) {
                $_SESSION['usuario'] = $usuario;
                header('Location: ../index.php');
                exit();
            } else {
                $error = "Usuario o contraseña incorrectos.";
            }
        } else {
            $error = "Error crítico: No se encuentra el archivo usuarios.txt";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
</head>
<body class="bg-dark text-light d-flex justify-content-center align-items-center vh-100">
    <div class="card bg-black border-secondary" style="width: 400px;">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Iniciar Sesión</h3>

            <?php if ($error != ""): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Usuario:</label>
                    <input type="text" name="usuario" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Entrar</button>
            </form>

            <div class="text-center mt-3">
                <a href="../index.php" class="btn btn-outline-secondary w-100">Volver al inicio</a>
            </div>
        </div>
    </div>
</body>
</html>