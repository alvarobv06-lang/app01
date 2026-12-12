<?php 
session_start(); 
require_once __DIR__ . '/../PHP/ej3_edad.php';

$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edad'])) 
    {
    $resultado = procesarEdad($_POST['edad']);
    
    // SI ES MAYOR DE EDAD, GUARDAMOS EN LA SESION QUE ES UN INVITADO MAYOR DE EDAD
    if ($resultado['exito'] && $resultado['mayor']) {
        $_SESSION['invitado_mayor_edad'] = true;
    }
    }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>3. Mayoría de Edad</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-gradient-info">
    <?php include __DIR__ . '/../PHP/includes/header.php'; ?>

    <div class="container mt-4">
        <h1 class="text-center mb-4">3. Mayoría de Edad</h1>
        
        <?php if ($resultado !== null): ?>
            <?php if ($resultado['exito']): ?>
                <div class="alert alert-success shadow-sm"><?= $resultado['mensaje'] ?></div>
            <?php else: ?>
                <div class="alert alert-danger shadow-sm"><?= $resultado['error'] ?></div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="card bg-black border-secondary mt-4" style="max-width: 500px; margin: 0 auto;">
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label">Introduce tu edad:</label>
                        <input type="text" name="edad" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-outline-light w-100">Comprobar</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>