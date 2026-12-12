<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$esSubpagina = strpos($_SERVER['PHP_SELF'], '/pags/') !== false || strpos($_SERVER['PHP_SELF'], '/PHP/') !== false;
$prefijo = $esSubpagina ? '../' : '';
?>
<nav class="navbar navbar-expand-lg bg-black border-bottom border-secondary mb-4">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="<?= $prefijo ?>index.php">Ejercicios IAW (App05)</a>
        
        <div class="navbar-nav ms-auto d-flex align-items-center gap-3">
            <?php if (isset($_SESSION['usuario'])): ?>
                <span class="text-white d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person-circle me-2" viewBox="0 0 16 16">
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                    </svg>
                    <?= htmlspecialchars($_SESSION['usuario']) ?>
                </span>
                <a class="btn btn-outline-danger btn-sm" href="<?= $prefijo ?>PHP/logout.php">Cerrar Sesión</a>
            <?php else: ?>
                <span class="text-white d-flex align-items-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person-circle me-2" viewBox="0 0 16 16">
                        <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0z"/>
                        <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8zm8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1z"/>
                    </svg>
                    Invitado
                </span>
                <!-- BOTÓN DE REGISTRO AÑADIDO AQUÍ -->
                <a class="btn btn-outline-success btn-sm" href="<?= $prefijo ?>pags/autoregistro.php">Crear Cuenta</a>
                <a class="btn btn-outline-primary btn-sm" href="<?= $prefijo ?>pags/login.php">Iniciar Sesión</a>
            <?php endif; ?>
        </div>
    </div>
</nav>