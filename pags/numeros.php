<?php 
session_start(); 
require_once __DIR__ . '/../PHP/ej4_numeros.php';

$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['limite'])) 
    {
    $resultado = procesarNumeros($_POST['limite']);
    }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>4. Números Ascendentes y Descendentes</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-dark">
    <?php include __DIR__ . '/../PHP/includes/header.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                
                <h1 class="text-center mb-4">4. Números Asc/Desc</h1>
                
                <?php if ($resultado !== null): ?>
                    <div class="alert alert-success shadow-sm">
                        <strong>Ascendente:</strong> <?= $resultado['asc'] ?><br>
                        <strong>Descendente:</strong> <?= $resultado['desc'] ?>
                    </div>
                <?php endif; ?>

                <!-- Ventana con borde naranja sutil y fondo negro -->
                <div class="card bg-black" style="border: 1px solid rgba(253, 126, 20, 0.5); border-radius: 10px;">
                    <div class="card-body p-4">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label class="form-label">Introduce un número límite:</label>
                                <input type="number" name="limite" class="form-control" required placeholder="Ej: 5">
                            </div>
                            <!-- Añadido color: #fff; para que el texto sea blanco y legible -->
                            <button type="submit" class="btn btn-outline-warning w-100 mt-3" style="border-color: #fd7e14; color: #fff;">Mostrar</button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
</body>
</html>