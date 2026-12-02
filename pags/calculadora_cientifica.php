<?php 
session_start(); 
require_once __DIR__ . '/../PHP/ej2_cientifica.php';

$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['num1']) && isset($_POST['num2'])) 
    {
    $resultado = procesarCalculadoraCientifica($_POST['num1'], $_POST['num2']);
    }
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>2. Calculadora Científica</title>
    <link rel="stylesheet" href="../assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
</head>
<body class="bg-gradient-warning">
    <?php include __DIR__ . '/../PHP/includes/header.php'; ?>

    <div class="container mt-4">
        <h1 class="text-center mb-4">2. Calculadora Científica</h1>
        
        <?php if ($resultado !== null): ?>
            <?php if ($resultado['exito']): ?>
                <div class="alert alert-info shadow-sm">
                    <strong>Suma:</strong> <?= $resultado['suma'] ?><br>
                    <strong>Resta:</strong> <?= $resultado['resta'] ?><br>
                    <strong>Multiplicación:</strong> <?= $resultado['mult'] ?><br>
                    <strong>División:</strong> <?= $resultado['div'] ?><br>
                    <strong>Potencia:</strong> <?= $resultado['pot'] ?><br>
                    <strong>Raíz:</strong> <?= $resultado['raiz'] ?>
                </div>
            <?php else: ?>
                <div class="alert alert-danger shadow-sm"><?= $resultado['error'] ?></div>
            <?php endif; ?>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Número 1, base:</label>
                    <input type="number" step="any" name="num1" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Número 2, exponente:</label>
                    <input type="number" step="any" name="num2" class="form-control" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Calcular</button>
        </form>
    </div>
</body>
</html>