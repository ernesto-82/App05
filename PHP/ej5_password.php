<?php
session_start();

<<<<<<< HEAD
// ESTABLECEMOS LA CONTRASEÑA POR DEFECTO LA PRIMERA VEZ QUE INICIAMOS SESION
if (!isset($_SESSION['password'])) 
    {
    $_SESSION['password'] = "1234"; // PASSWORD INICIAL
    }
// COMPROBAMOS QUE NOS LLEGAN EL USUARIO Y LA CONTRASEÑA
=======
// Establecemos la contraseña por defecto la primera vez que logueamos
if (!isset($_SESSION['password'])) 
    {
    $_SESSION['password'] = "1234"; // Contraseña inicial
    }
// Comprobamos que nos llegan el usuario y la contraseña
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
if (isset($_POST['usuario']) && isset($_POST['nueva'])) 
    {
    $usuario = $_POST['usuario'];
    $nueva = $_POST['nueva'];

<<<<<<< HEAD
    try {
        // VALIDACION PASSWORD
=======
    try 
        {
        // Validación contraseña
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
        if ($nueva !== $_SESSION['password']) 
            {
            throw new Exception("La contraseña es incorrecta.");
            }

<<<<<<< HEAD
        // SI TODO ESTÁ BIEN, GUARDAMOS EL USUARIO EN LA SESION
        $_SESSION['usuario'] = $usuario;
        
        // REDIRIGIMOS CON MENSAJE DE EXITO
=======
        // Si todo está bien, guardamos el usuario en la sesión
        $_SESSION['usuario'] = $usuario;
        
        // Redirigimos con mensaje de éxito
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
        header("Location: ../pags/cambio_password.php?tipo=exito&mensaje=Bienvenido " . urlencode($usuario));
        exit;
        } 
    catch (Exception $error) 
        {
        header("Location: ../pags/cambio_password.php?tipo=error&mensaje=" . urlencode($error->getMessage()));
        exit;
        }
    } 
else 
    {
    header("Location: ../pags/cambio_password.php");
    exit;
    }
?>