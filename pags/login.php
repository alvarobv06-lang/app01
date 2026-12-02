<?php
session_start();
require_once __DIR__ . '/../PHP/includes/logger.php';

// SI YA ESTA LOGUEADO, LO MANDAMOS AL INDEX
if (isset($_SESSION['usuario'])) 
    {
    header('Location: ../index.php');
    exit();
    }

$error = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);

    if (empty($usuario) || empty($password)) 
        {
        $error = "Por favor, rellena todos los campos.";
    } 
    else {
        // LEEMOS EL ARCHIVO DE USUARIOS PARA VERIFICAR CREDENCIALES
        $rutaUsuarios = __DIR__ . '/../usuarios.txt';
        $usuarios = file($rutaUsuarios, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $loginCorrecto = false;

        foreach ($usuarios as $linea) 
            {
            list($userFile, $passFile) = explode(':', $linea);
            if ($userFile === $usuario && $passFile === $password) 
                {
                $loginCorrecto = true;
                break;
            }
        }

        if ($loginCorrecto) 
            {
            $_SESSION['usuario'] = $usuario;
            registrar_log_txt("Inicio de sesión correcto", $usuario);
            header('Location: ../index.php');
            exit();
        } 
        else {
            $error = "Usuario o contraseña incorrectos.";
            registrar_log_txt("Intento de inicio de sesión fallido", $usuario);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Iniciar Sesión</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center" style="height: 100vh;">
    <div class="card bg-black border-secondary card-glow" style="width: 350px;">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Iniciar Sesión</h3>
            
            <?php if ($error != ""): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Usuario:</label>
                    <input type="text" name="usuario" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-anim mb-3">Entrar</button>
            </form>
            
            <a href="../index.php" class="btn btn-outline-secondary w-100 btn-anim mb-3">Continuar como invitado</a>
            
            <hr class="border-secondary">
            
            <a href="../index.php" class="btn btn-link text-light w-100 text-decoration-none">Volver al inicio</a>
        </div>
    </div>
</body>
</html>