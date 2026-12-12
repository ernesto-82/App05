<?php
session_start();

<<<<<<< HEAD
// ELIMINAMOS LAS VARIABLES DE SESION
$_SESSION = array();

// SI EXISTE COOKIE DE SESION LA ELIMINAMOS DEL NAVEGADOR
=======
// eliminamos las variables
$_SESSION = array();

// si hay cookie de sesión, la borramos del navegador
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
if (ini_get("session.use_cookies")) 
    {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
    }
session_destroy();

<<<<<<< HEAD
// REDIRIGIMOS AL INDEX
=======
// redirigimos al index
>>>>>>> e9b6956fedbbcfaaf498ed00b6c3c627fb86698d
header("Location: ../index.html");
exit;
?>