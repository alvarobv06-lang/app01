<?php
session_start();
require_once __DIR__ . '/../PHP/includes/db.php';

// SI EXISTE SESION INICIADA, LO REDIRIGIMOS AL INDEX
if (isset($_SESSION['usuario'])) 
    {
    header('Location: ../index.php');
    exit();
    }

$error = "";
$exito = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
    $usuario = trim($_POST['usuario']);
    $password = trim($_POST['password']);
    $confirmar = trim($_POST['confirmar']);

    if (empty($usuario) || empty($password) || empty($confirmar)) 
        {
        $error = "Por favor, rellena todos los campos.";
        } 
        elseif ($password !== $confirmar) 
            {
            $error = "Las contraseñas no coinciden.";
            }
    else {
        try {
            // COMPROBAMOS SI EL USUARIO EXISTE EN LA BASE DE DATOS
            $stmt = $pdo->prepare("SELECT id FROM usuarios WHERE LOWER(nombre) = LOWER(:nombre)");
            $stmt->execute(['nombre' => $usuario]);
            
            if ($stmt->fetch()) 
                {
                $error = "Ese nombre de usuario ya está en uso. Elige otro.";
                } 
            else {
                // ENCRIPTAMOS LA CONTRASEÑA ANTES DE GUARDARLA
                $hash = password_hash($password, PASSWORD_DEFAULT);
                
                // INSERTAMOS EL NUEVO USUARIO EN LA BASE DE DATOS, ROL = USER POR DEFECTO
                $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, password, rol) VALUES (:nombre, :password, 'user')");
                $stmt->execute(['nombre' => $usuario, 'password' => $hash]);
                
                $exito = "¡Registro completado con éxito! Ya puedes iniciar sesión.";
                }
            } 
        catch (PDOException $e) 
            {
            $error = "ERROR INTERNO DE SERVIDOR: " . $e->getMessage();
            }
        }
    }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Crear Cuenta - App05</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-dark d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card bg-black border-secondary card-glow" style="width: 400px;">
        <div class="card-body p-4">
            <h3 class="text-center mb-4">Crear Cuenta</h3>
            
            <?php if ($error != ""): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            
            <?php if ($exito != ""): ?>
                <div class="alert alert-success py-2"><?= htmlspecialchars($exito) ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label">Nombre de Usuario:</label>
                    <input type="text" name="usuario" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Contraseña:</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Repetir Contraseña:</label>
                    <input type="password" name="confirmar" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100 btn-anim mb-3">Registrarse</button>
            </form>
            
            <hr class="border-secondary">
            <div class="text-center">
                <span class="text-secondary">¿Ya tienes cuenta?</span> 
                <a href="login.php" class="text-info text-decoration-none">Inicia sesión aquí</a>
            </div>
        </div>
    </div>
</body>
</html>