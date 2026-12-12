<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$estaLogueado = isset($_SESSION['usuario']);
$esAdmin = $estaLogueado && ($_SESSION['usuario'] === 'admin' || $_SESSION['usuario'] === 'Admin');
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>MENU - App05</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="bg-dark">
    
    <!-- NAVBAR -->
    <?php include __DIR__ . '/PHP/includes/header.php'; ?>

    <!-- CONTENIDO -->
    <div class="container mt-4">
        <h1 class="text-center mb-4 text-light">Ejercicios de Programación Orientada a Objetos y Excepciones</h1>

        <?php if (!$estaLogueado): ?>
            <div class="alert alert-secondary border-secondary text-center mb-5">
                Estás navegando como invitado. <a href="pags/login.php" class="alert-link">Inicia sesión</a> para acceder a la gestión de usuarios y logs.
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Tarjeta 1 -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-info card-hover">
                    <div class="card-body">
                        <h5 class="card-title">1. Calculadora Básica</h5>
                        <p class="card-text text-secondary">Operaciones básicas usando Clases.</p>
                        <a href="pags/calculadora_basica.php" class="btn btn-outline-info btn-hover-info">Entrar</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 2 -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-warning card-hover">
                    <div class="card-body">
                        <h5 class="card-title">2. Calculadora Científica</h5>
                        <p class="card-text text-secondary">Herencia de clases y raíces.</p>
                        <a href="pags/calculadora_cientifica.php" class="btn btn-outline-warning btn-hover-warning">Entrar</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 3 -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-primary card-hover">
                    <div class="card-body">
                        <h5 class="card-title">3. Mayoría de Edad</h5>
                        <p class="card-text text-secondary">Comprobación con formularios POST.</p>
                        <a href="pags/mayoria_edad.php" class="btn btn-outline-primary btn-hover-primary">Entrar</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 4 -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 card-hover" style="border-color: #fd7e14;">
                    <div class="card-body">
                        <h5 class="card-title">4. Números Asc/Desc</h5>
                        <p class="card-text text-secondary">Bucles aplicados a datos del usuario.</p>
                        <a href="pags/numeros.php" class="btn btn-outline-warning btn-hover-orange" style="border-color: #fd7e14; color: #fd7e14;">Entrar</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 5 -->
            <?php if ($estaLogueado): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 card-hover" style="border-color: #084298;">
                        <div class="card-body">
                            <h5 class="card-title">5. Cambio de Contraseña</h5>
                            <p class="card-text text-secondary">Validación de contraseñas y sesiones.</p>
                            <a href="pags/cambio_password.php" class="btn btn-outline-primary btn-hover-darkblue" style="border-color: #084298; color: #084298;">Entrar</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tarjeta 8 -->
            <?php if ($estaLogueado): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 card-hover" style="border-color: #d35400;">
                        <div class="card-body">
                            <h5 class="card-title">Mi Perfil</h5>
                            <p class="card-text text-secondary">Ver mis datos y gestionar mi cuenta.</p>
                            <!-- SOLUCIÓN A PRUEBA DE BALAS: Sin clases de color, solo estilo y eventos -->
                            <a href="pags/perfil.php" class="btn" 
                               style="border: 1px solid #d35400; color: #d35400; background-color: transparent;" 
                               onmouseover="this.style.backgroundColor='#d35400'; this.style.color='#000';" 
                               onmouseout="this.style.backgroundColor='transparent'; this.style.color='#d35400';">
                               Ver Perfil
                            </a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Tarjeta 6 -->
            <?php if ($esAdmin): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-danger card-hover">
                        <div class="card-body">
                            <h5 class="card-title">6. Logs del Sistema</h5>
                            <p class="card-text text-secondary">Consulta de registros (solo admin).</p>
                            <a href="PHP/ver_log.php" class="btn btn-outline-danger btn-hover-danger">Ver Logs</a>
                        </div>
                    </div>
                </div>

                <!-- Tarjeta 7 -->
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-danger card-hover">
                        <div class="card-body">
                            <h5 class="card-title">7. Gestión de Usuarios</h5>
                            <p class="card-text text-secondary">Administrar cuentas y roles de la BD.</p>
                            <a href="pags/admin_usuarios.php" class="btn btn-outline-danger btn-hover-danger">Gestionar</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>
</body>
</html>