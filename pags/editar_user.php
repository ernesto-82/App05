<?php
session_start();
require_once __DIR__ . '/../PHP/includes/db.php';

// Seguridad: Solo el admin entra aquí
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

if (!isset($_GET['id'])) {
    header('Location: admin_usuarios.php');
    exit();
}

$id = $_GET['id'];
$mensaje = "";
$tipo_mensaje = "info";

// 1. Lógica para guardar los cambios (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $rol = $_POST['rol'];
    $password = trim($_POST['password']);
    $password_confirm = trim($_POST['password_confirm']);

    try {
        // Validación: Si el usuario ha escrito una contraseña, comprobamos que coincidan
        if (!empty($password) && $password !== $password_confirm) {
            $mensaje = "Error: Las contraseñas no coinciden.";
            $tipo_mensaje = "danger";
        } else {
            // Si coinciden (o si están vacías), procedemos a actualizar
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE usuarios SET nombre = :nombre, rol = :rol, password = :password WHERE id = :id");
                $stmt->execute(['nombre' => $nombre, 'rol' => $rol, 'password' => $hash, 'id' => $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE usuarios SET nombre = :nombre, rol = :rol WHERE id = :id");
                $stmt->execute(['nombre' => $nombre, 'rol' => $rol, 'id' => $id]);
            }
            $mensaje = "Usuario actualizado correctamente.";
            $tipo_mensaje = "success";
        }
    } catch (PDOException $e) {
        $mensaje = "Error al actualizar: " . $e->getMessage();
        $tipo_mensaje = "danger";
    }
}

// 2. Lógica para cargar los datos actuales del usuario
try {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();

    if (!$user) {
        die("Usuario no encontrado.");
    }
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-dark">
    <div class="container mt-5">
        <!-- Ventana con borde rojo sutil -->
        <div class="card bg-black" style="max-width: 600px; margin: 0 auto; border: 1px solid rgba(220, 53, 69, 0.5); border-radius: 10px;">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Editar Usuario</h3>
                
                <?php if ($mensaje != ""): ?>
                    <div class="alert alert-<?= $tipo_mensaje ?>"><?= htmlspecialchars($mensaje) ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Nombre de Usuario:</label>
                        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($user['nombre']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Rol:</label>
                        <select name="rol" class="form-select">
                            <option value="user" <?= $user['rol'] === 'user' ? 'selected' : '' ?>>Usuario normal (user)</option>
                            <option value="admin" <?= $user['rol'] === 'admin' ? 'selected' : '' ?>>Administrador (admin)</option>
                        </select>
                    </div>

                    <hr class="border-secondary my-4">
                    <p class="text-secondary small mb-3">Deja los campos de contraseña en blanco si no deseas cambiarla.</p>

                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña:</label>
                        <input type="password" name="password" class="form-control" placeholder="Nueva contraseña...">
                    </div>

                    <!-- NUEVO CAMPO: Repetir Contraseña -->
                    <div class="mb-3">
                        <label class="form-label">Repetir Nueva Contraseña:</label>
                        <input type="password" name="password_confirm" class="form-control" placeholder="Repite la nueva contraseña...">
                    </div>

                    <div class="d-flex gap-2 mt-4">
                        <!-- Botón Guardar en Rojo -->
                        <button type="submit" class="btn btn-danger w-50">Guardar Cambios</button>
                        <!-- Botón Cancelar en gris oscuro -->
                        <a href="admin_usuarios.php" class="btn btn-outline-secondary w-50">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>