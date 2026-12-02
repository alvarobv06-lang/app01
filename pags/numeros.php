<?php 
session_start(); 
require_once __DIR__ . '/../PHP/ej4_numeros.php';

$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['limite'])) 
    {
    $resultado = procesarNumeros($_POST['limite']);
    }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>4. Números Ascendentes y Descendentes</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-gradient-orange">
    <?php include __DIR__ . '/../PHP/includes/header.php'; ?>

    <div class="container mt-4">
        <h1 class="text-center mb-4">4. Números Ascendentes y Descendentes</h1>
        
        <?php if ($resultado !== null): ?>
            <div class="alert alert-success shadow-sm">
                <strong>Ascendente:</strong> <?= $resultado['asc'] ?><br>
                <strong>Descendente:</strong> <?= $resultado['desc'] ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3" style="max-width: 300px;">
                <label>Introduce un número límite:</label>
                <input type="number" name="limite" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Mostrar</button>
        </form>
    </div>
</body>
</html>