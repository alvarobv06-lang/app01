<?php
session_start();

// ELIMINAMOS LAS VARIABLES DE SESION
$_SESSION = array();

// SI EXISTE COOKIE DE SESION LA ELIMINAMOS DEL NAVEGADOR
if (ini_get("session.use_cookies")) 
    {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
    }
session_destroy();

// REDIRIGIMOS AL INDEX
header("Location: ../index.html");
exit;
?>