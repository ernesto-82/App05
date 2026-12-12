<<<<<<< HEAD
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
=======
<?php session_start(); ?>
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Cambio de Contraseña</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
<<<<<<< HEAD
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

=======
</head>
<body class="bg-dark">
    <nav class="navbar navbar-expand-lg bg-black border-bottom border-secondary mb-4">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="../index.html">BIENVENIDO</a>

            <div class="navbar-nav me-auto">
                <a class="nav-link text-light" href="calculadora_basica.php">1. Calculadora</a>
                <a class="nav-link text-light" href="calculadora_cientifica.php">2. Científica</a>
                <a class="nav-link text-light" href="mayoria_edad.php">3. Edad</a>
                <a class="nav-link text-light" href="numeros.php">4. Números</a>
                <a class="nav-link text-info fw-bold" href="cambio_password.php">5. Contraseña</a>
            </div>

            <!-- perfil -->
            <div class="d-flex align-items-center">
                <?php if (isset($_SESSION['usuario'])): ?>
                    <span class="text-white me-3 d-flex align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person-circle me-2" viewBox="0 0 16 16">
                            <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                            <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                        </svg>
                        <?php echo $_SESSION['usuario']; ?>
                    </span>
                    
                    <?php if ($_SESSION['usuario'] === 'Admin'): ?>
                        <a class="nav-link text-warning fw-bold me-3" href="ver_log.php">Logs</a>
                    <?php endif; ?>

                    <a class="nav-link text-danger fw-bold" href="../PHP/cerrar_sesion.php">Salir</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h1>Cambio de Contraseña</h1>
        
        <?php
        // mensajes de éxito o error que devuelva el backend
        if (isset($_GET['mensaje'])) 
            {
            $tipo = ($_GET['tipo'] == 'error') ? 'danger' : 'success';
            echo "<div class='alert alert-$tipo'>" . htmlspecialchars($_GET['mensaje']) . "</div>";
            }
        ?>

        <div class="card bg-black border-secondary mt-4" style="max-width: 500px;">
            <div class="card-body">
                <!-- datos al backend -->
                <form action="../PHP/ej5_password.php" method="POST">
                    <div class="mb-3">
                        <label class="form-label">Nombre de Usuario:</label>
                        <input type="text" name="usuario" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña:</label>
                        <input type="password" name="nueva" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-light w-100">Entrar</button>
                </form>
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
            </div>
        </div>
    </div>
</body>
</html>