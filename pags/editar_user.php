<?php
session_start();
require_once __DIR__ . '/../PHP/includes/db.php';

// Seguridad: Solo el admin entra aquí
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') 
    {
    header('Location: ../index.php');
    exit();
    }

// Comprobamos que nos llega un ID por la URL
if (!isset($_GET['id'])) 
    {
    header('Location: admin_usuarios.php');
    exit();
    }

$id = $_GET['id'];
$mensaje = "";

// Si el formulario se envía
if ($_SERVER['REQUEST_METHOD'] === 'POST') 
    {
    $nombre = trim($_POST['nombre']);
    $rol = $_POST['rol'];
    $password = trim($_POST['password']);

    try {
        if (!empty($password)) 
            {
            // Si ha escrito una contraseña, la encriptamos y la actualizamos
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE usuarios SET nombre = :nombre, rol = :rol, password = :password WHERE id = :id");
            $stmt->execute(['nombre' => $nombre, 'rol' => $rol, 'password' => $hash, 'id' => $id]);
            } 
        else {
            // Si no hay contraseña, solo actualizamos nombre y rol
            $stmt = $pdo->prepare("UPDATE usuarios SET nombre = :nombre, rol = :rol WHERE id = :id");
            $stmt->execute(['nombre' => $nombre, 'rol' => $rol, 'id' => $id]);
            }
        $mensaje = "Usuario actualizado correctamente.";
        } 
    catch (PDOException $e) 
        {
        $mensaje = "Error al actualizar: " . $e->getMessage();
        }
    }

// Cargamos los datos actuales del usuario para mostrarlos en el formulario
try {
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();

    if (!$user) 
        {
        die("Usuario no encontrado.");
        }
    } 
catch (PDOException $e) 
    {
    die("Error: " . $e->getMessage());
    }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>Editar Usuario</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-dark">
    <div class="container mt-5">
        <div class="card bg-black border-info card-glow" style="max-width: 600px; margin: 0 auto;">
            <div class="card-body p-4">
                <h3 class="text-center mb-4">Editar Usuario</h3>
                
                <?php if ($mensaje != ""): ?>
                    <div class="alert alert-info"><?= htmlspecialchars($mensaje) ?></div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Nombre de Usuario:</label>
                        <input type="text" name="nombre" class="form-control" value="<?= htmlspecialchars($user['nombre']) ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Rol:</label>
                        <select name="rol" class="form-select">
                            <option value="user" <?= $user['rol'] === 'user' ? 'selected' : '' ?>>Usuario normal (user)</option>
                            <option value="admin" <?= $user['rol'] === 'admin' ? 'selected' : '' ?>>Administrador (admin)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Nueva Contraseña (dejar en blanco para no cambiar):</label>
                        <input type="password" name="password" class="form-control" placeholder="Nueva contraseña...">
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary w-50">Guardar Cambios</button>
                        <a href="admin_usuarios.php" class="btn btn-secondary w-50">Cancelar</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>