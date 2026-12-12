<?php
session_start();

if (!isset($_SESSION['usuario']) || $_SESSION['usuario'] !== 'Admin') {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Gestión de Usuarios</title>
</head>
<body>

    <h2>Lista de Usuarios</h2>
    <a href="../index.php">Volver al inicio</a>
    <br><br>

    <table border="1">
        <tr>
            <th>Número</th>
            <th>Usuario</th>
            <th>Contraseña</th>
            <th>Acciones</th>
        </tr>

        <?php

        $archivo = '../usuarios.txt';
        
        if (file_exists($archivo)) {
            // file() convierte el txt en una lista (array) donde cada línea es un elemento
            $lineas = file($archivo, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            
            foreach ($lineas as $numero_linea => $contenido) {
                
                $datos = explode(",", $contenido);
                $usuario = $datos[0];
                $password = $datos[1];

                echo "<tr>";
                echo "<td>$numero_linea</td>";
                echo "<td>$usuario</td>";
                echo "<td>$password</td>";
                echo "<td>
                        <a href='editar_usuarios.php?id=$numero_linea'>Editar</a> | 
                        <a href='../PHP/borrar_usuario.php?id=$numero_linea' onclick='return confirm(\"¿Seguro que quieres borrar?\")'>Borrar</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No se encontró el archivo usuarios.txt</td></tr>";
        }
        ?>
    </table>

</body>
</html>