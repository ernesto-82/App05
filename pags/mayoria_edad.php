<?php 
session_start(); 
require_once __DIR__ . '/../PHP/ej3_edad.php';

$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edad'])) 
    {
    $resultado = procesarEdad($_POST['edad']);
    }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>3. Mayoría de Edad</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-dark">
    <?php include __DIR__ . '/../PHP/includes/header.php'; ?>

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