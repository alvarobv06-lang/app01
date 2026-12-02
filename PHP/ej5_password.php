<?php
session_start();

// ESTABLECEMOS LA CONTRASEÑA POR DEFECTO LA PRIMERA VEZ QUE INICIAMOS SESION
if (!isset($_SESSION['password'])) 
    {
    $_SESSION['password'] = "1234"; // PASSWORD INICIAL
    }
// COMPROBAMOS QUE NOS LLEGAN EL USUARIO Y LA CONTRASEÑA
if (isset($_POST['usuario']) && isset($_POST['nueva'])) 
    {
    $usuario = $_POST['usuario'];
    $nueva = $_POST['nueva'];

    try {
        // VALIDACION PASSWORD
        if ($nueva !== $_SESSION['password']) 
            {
            throw new Exception("La contraseña es incorrecta.");
            }

        // SI TODO ESTÁ BIEN, GUARDAMOS EL USUARIO EN LA SESION
        $_SESSION['usuario'] = $usuario;
        
        // REDIRIGIMOS CON MENSAJE DE EXITO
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