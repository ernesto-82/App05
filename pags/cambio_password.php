<?php
session_start();
require_once __DIR__ . '/../PHP/includes/db.php';

// Si no está logueado, lo echamos al login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

$mensaje = "";
$tipo_mensaje = "info";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actual = trim($_POST['actual']);
    $nueva = trim($_POST['nueva']);
    $confirmar = trim($_POST['confirmar']);

    if (empty($actual) || empty($nueva) || empty($confirmar)) {
        $mensaje = "Por favor, rellena todos los campos.";
        $tipo_mensaje = "danger";
    } elseif ($nueva !== $confirmar) {
        $mensaje = "Error: Las nuevas contraseñas no coinciden.";
        $tipo_mensaje = "danger";
    } elseif (strlen($nueva) < 4) {
        $mensaje = "Error: La nueva contraseña debe tener al menos 4 caracteres.";
        $tipo_mensaje = "danger";
    } else {
        try {
            // 1. Buscamos al usuario en la BD para verificar su contraseña actual
            $stmt = $pdo->prepare("SELECT password FROM usuarios WHERE nombre = :nombre");
            $stmt->execute(['nombre' => $_SESSION['usuario']]);
            $userDB = $stmt->fetch();

            if ($userDB && password_verify($actual, $userDB['password'])) {
                // 2. Si la contraseña actual es correcta, encriptamos la nueva
                $nuevo_hash = password_hash($nueva, PASSWORD_DEFAULT);
                
                // 3. Actualizamos la contraseña en la BD
                $stmt = $pdo->prepare("UPDATE usuarios SET password = :password WHERE nombre = :nombre");
                $stmt->execute(['password' => $nuevo_hash, 'nombre' => $_SESSION['usuario']]);
                
                $mensaje = "¡Contraseña actualizada correctamente!";
                $tipo_mensaje = "success";
            } else {
                $mensaje = "Error: La contraseña actual es incorrecta.";
                $tipo_mensaje = "danger";
            }
        } catch (PDOException $e) {
            $mensaje = "Error del servidor: " . $e->getMessage();
            $tipo_mensaje = "danger";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Cambio de Contraseña</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-dark">
    <?php include __DIR__ . '/../PHP/includes/header.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <h1 class="text-center mb-4">Cambio de Contraseña</h1>
                
                <?php if ($mensaje != ""): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?> shadow-sm text-center">
                        <?= htmlspecialchars($mensaje) ?>
                    </div>
                <?php endif; ?>

                <!-- Ventana con borde azul oscuro sutil y fondo negro -->
                <div class="card bg-black" style="border: 1px solid rgba(8, 66, 152, 0.6); border-radius: 10px;">
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Contraseña Actual:</label>
                                <input type="password" name="actual" class="form-control" required>
                            </div>
                            
                            <hr class="border-secondary my-4">
                            
                            <div class="mb-3">
                                <label class="form-label">Nueva Contraseña:</label>
                                <input type="password" name="nueva" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Repetir Nueva Contraseña:</label>
                                <input type="password" name="confirmar" class="form-control" required>
                            </div>

                            <!-- Botón con el fondo azul, texto blanco y tamaño correcto -->
                            <button type="submit" class="btn w-100 mt-3 p-3 fs-5 btn-hover-custom-darkblue" style="background-color: #084298; color: #fff; border: 1px solid #084298;">Actualizar Contraseña</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>