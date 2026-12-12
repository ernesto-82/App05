<<<<<<< HEAD
<?php 
session_start(); 
require_once __DIR__ . '/../PHP/ej3_edad.php';

$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edad'])) 
    {
    $resultado = procesarEdad($_POST['edad']);
    }
?>
=======
<?php session_start(); ?>
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>3. Mayoría de Edad</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-dark">
<<<<<<< HEAD
    <?php include __DIR__ . '/../PHP/includes/header.php'; ?>
=======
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
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <h1 class="text-center mb-4">3. Mayoría de Edad</h1>
                
                <?php if ($resultado !== null): ?>
                    <?php if ($resultado['exito']): ?>
                        <!-- Si es mayor, alerta verde. Si es menor, alerta roja -->
                        <div class="alert alert-<?= $resultado['mayor'] ? 'success' : 'danger' ?> shadow-sm text-center">
                            <?= $resultado['mensaje'] ?>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger shadow-sm"><?= $resultado['error'] ?></div>
                    <?php endif; ?>
                <?php endif; ?>

                <!-- Ventana con borde azul primario sutil y fondo negro -->
                <div class="card bg-black" style="border: 1px solid rgba(13, 110, 253, 0.5); border-radius: 10px;">
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Introduce tu edad:</label>
                                <input type="text" name="edad" class="form-control" required placeholder="Ej: 20">
                            </div>
                            
                            <!-- Botón con el borde azul primario -->
                            <button type="submit" class="btn btn-outline-primary w-100 mt-3">Comprobar Edad</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>