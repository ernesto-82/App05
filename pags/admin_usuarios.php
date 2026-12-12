<?php
session_start();
require_once __DIR__ . '/../PHP/includes/db.php';

// 1. CONTROL DE SEGURIDAD
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header('Location: ../index.php');
    exit();
}

$mensaje = "";

// 2. LÓGICA PARA BORRAR UN USUARIO
if (isset($_GET['borrar_id'])) {
    $id_borrar = $_GET['borrar_id'];
    try {
        $stmt = $pdo->prepare("SELECT nombre FROM usuarios WHERE id = :id");
        $stmt->execute(['id' => $id_borrar]);
        $userToDelete = $stmt->fetch();

        if ($userToDelete && $userToDelete['nombre'] !== $_SESSION['usuario']) {
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = :id");
            $stmt->execute(['id' => $id_borrar]);
            $mensaje = "Usuario eliminado correctamente.";
        } else {
            $mensaje = "No puedes borrar tu propia cuenta de administrador.";
        }
    } catch (PDOException $e) {
        $mensaje = "Error al borrar: " . $e->getMessage();
    }
}

// 3. LÓGICA PARA LISTAR USUARIOS
try {
    $stmt = $pdo->query("SELECT id, nombre, rol FROM usuarios");
    $usuarios = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Error al cargar usuarios: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-dark">
    
    <?php include __DIR__ . '/../PHP/includes/header.php'; ?>

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Gestión de Usuarios</h2>
            <a href="../index.php" class="btn btn-outline-secondary">Volver al Inicio</a>
        </div>

        <?php if ($mensaje != ""): ?>
            <div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div>
        <?php endif; ?>

        <!-- Ventana con borde rojo sutil y fondo negro -->
        <div class="card bg-black" style="border: 1px solid rgba(220, 53, 69, 0.5); border-radius: 10px;">
            <div class="card-body">
                <table class="table table-dark table-hover align-middle">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombre</th>
                            <th>Rol</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $user): ?>
                            <tr>
                                <td><?= $user['id'] ?></td>
                                <td><?= htmlspecialchars($user['nombre']) ?></td>
                                <td>
                                    <span class="badge <?= $user['rol'] === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                        <?= $user['rol'] ?>
                                    </span>
                                </td>
                                <td>
                                    <!-- Botón de Editar -->
                                    <a href="editar_user.php?id=<?= $user['id'] ?>" class="btn btn-sm btn-outline-info me-2">Editar</a>
                                    
                                    <!-- Botón de Borrar -->
                                    <a href="?borrar_id=<?= $user['id'] ?>" 
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('¿Seguro que quieres borrar a este usuario?');">
                                       Borrar
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>