<?php
session_start();
require_once __DIR__ . '/../PHP/includes/logger.php';

// LO ENVIAMOS AL LOGIN SI NO TIENE SESION INICIADA
if (!isset($_SESSION['usuario'])) 
    {
    header('Location: ../pags/login.php');
    exit();
    }

$mensaje = "";
$tipo = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
    $actual = trim($_POST['actual']);
    $nueva = trim($_POST['nueva']);
    
    $rutaUsuarios = __DIR__ . '/../usuarios.txt';
    $usuarios = file($rutaUsuarios, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    $nuevasLineas = [];
    $cambioExitoso = false;
    $passActualCorrecta = false;

    foreach ($usuarios as $linea) 
        {
        list($userFile, $passFile) = explode(':', $linea);
        
        // SI TIENE SESION INICIADA, SOLO PUEDE CAMBIAR SU CONTRASEÑA
        if ($userFile === $_SESSION['usuario']) 
            {
            if ($passFile === $actual) 
                {
                $passActualCorrecta = true;
                // ALMACENAMOS LA NUEVA CONTRASEÑA
                $nuevasLineas[] = $userFile . ':' . $nueva;
                $cambioExitoso = true;
            } 
            else {
                $nuevasLineas[] = $linea; // DEJAMOS LA LINEA IGUAL
            }
            } 
        else {
            $nuevasLineas[] = $linea; // GUARDAMOS LOS DEMAS USUAIRIOS IGUAL
            }
        }

    if ($cambioExitoso) 
        {
        // NUEVO ARCHIVO CON LA CONTRASEÑA ACTUALIZADA
        file_put_contents($rutaUsuarios, implode(PHP_EOL, $nuevasLineas) . PHP_EOL);
        $mensaje = "Contraseña actualizada correctamente.";
        $tipo = "success";
        registrar_log_txt("Cambio de contraseña exitoso", $_SESSION['usuario']);
        } 
        elseif (!$passActualCorrecta) 
            {
            $mensaje = "La contraseña actual es incorrecta.";
            $tipo = "danger";
            }
    }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Cambio de Contraseña</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-gradient-success">
    <?php include __DIR__ . '/../PHP/includes/header.php'; ?>

    <div class="container mt-4">
        <h1 class="text-center mb-4">5. Cambio de Contraseña</h1>
        
        <?php if ($mensaje != ""): ?>
            <div class="alert alert-<?= $tipo ?> shadow-sm text-center"><?= $mensaje ?></div>
        <?php endif; ?>

        <div class="card bg-black border-success card-glow card-glow-border-success mt-4 mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Contraseña Actual:</label>
                        <input type="password" name="actual" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña:</label>
                        <input type="password" name="nueva" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-light w-100 btn-anim btn-hover-success">Cambiar Contraseña</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>