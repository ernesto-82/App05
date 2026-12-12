<?php
session_start();
require_once __DIR__ . '/../PHP/includes/db.php';
require_once __DIR__ . '/../PHP/includes/logger.php';

// Si no está logueado, lo echamos al login
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit();
}

$mensaje = "";

// Obtenemos los datos del usuario para mostrarlos y saber su rol
try {
    $stmt = $pdo->prepare("SELECT nombre, rol FROM usuarios WHERE nombre = :nombre");
    $stmt->execute(['nombre' => $_SESSION['usuario']]);
    $userDB = $stmt->fetch();
    
    if (!$userDB) {
        die("Usuario no encontrado.");
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

// Lógica para BORRAR la cuenta
if (isset($_POST['borrar_cuenta'])) {
    // SEGURIDAD: Si el rol es admin, bloqueamos el borrado
    if (strtolower($userDB['rol']) === 'admin') {
        $mensaje = "Seguridad: Los administradores no pueden eliminar su propia cuenta.";
    } else {
        try {
            // Borramos al usuario de la base de datos
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE nombre = :nombre");
            $stmt->execute(['nombre' => $_SESSION['usuario']]);
            
            // Cerramos la sesión
            session_unset();
            session_destroy();
            
            // Redirigimos al inicio
            header('Location: ../index.php');
            exit();
        } catch (PDOException $e) {
            $mensaje = "Error al borrar la cuenta: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-dark">
    <?php include __DIR__ . '/../PHP/includes/header.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <h1 class="text-center mb-4">Mi Perfil</h1>
                
                <?php if ($mensaje != ""): ?>
                    <div class="alert alert-danger shadow-sm text-center"><?= htmlspecialchars($mensaje) ?></div>
                <?php endif; ?>

                <!-- Ventana con borde naranja oscuro sutil y fondo negro -->
                <div class="card bg-black" style="border: 1px solid rgba(211, 84, 0, 0.6); border-radius: 10px;">
                    <div class="card-body p-4">
                        
                        <div class="mb-4">
                            <label class="form-label text-secondary">Nombre de Usuario:</label>
                            <p class="fs-4 text-light mb-0"><?= htmlspecialchars($userDB['nombre']) ?></p>
                        </div>

                        <div class="mb-4">
                            <label class="form-label text-secondary">Rol en la aplicación:</label>
                            <p class="fs-5">
                                <?php if (strtolower($userDB['rol']) === 'admin'): ?>
                                    <span class="badge bg-danger">Administrador</span>
                                <?php else: ?>
                                    <span class="badge bg-primary">Usuario Normal</span>
                                <?php endif; ?>
                            </p>
                        </div>

                        <hr class="border-secondary my-4">
                        
                        <?php if (strtolower($userDB['rol']) === 'admin'): ?>
                            <!-- Si es admin, mostramos un aviso en lugar del botón -->
                            <div class="alert alert-warning text-center mb-0">
                                <strong>Cuenta Protegida:</strong> Los administradores no pueden eliminar su propia cuenta.
                            </div>
                        <?php else: ?>
                            <!-- Si es usuario normal, mostramos el botón de borrar -->
                            <form method="POST" action="">
                                <button type="submit" name="borrar_cuenta" class="btn btn-danger w-100 p-3 fs-5" onclick="return confirm('¿Estás seguro de que quieres borrar tu cuenta? Esta acción no se puede deshacer.');">Eliminar mi cuenta</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>