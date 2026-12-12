<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$estaLogueado = isset($_SESSION['usuario']);
$esAdmin = $estaLogueado && ($_SESSION['usuario'] === 'admin' || $_SESSION['usuario'] === 'Admin');
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <title>MENU - App05</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/custom.css">
</head>
<body class="bg-dark">
    
    <!-- ================= NAVBAR ================= -->
    <nav class="navbar navbar-expand-lg bg-black border-bottom border-secondary mb-5">
        <div class="container">
            <a class="navbar-brand text-white fw-bold" href="index.php">Ejercicios IAW (App05)</a>
            
            <div class="navbar-nav ms-auto text-light align-items-center">
                <?php if ($estaLogueado): ?>
                    <a class="btn btn-outline-danger btn-sm btn-anim me-3" href="PHP/logout.php">Cerrar Sesión</a>
                    <span>👤 Bienvenido, <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong></span>
                <?php else: ?>
                    <span class="me-3">👤 Invitado</span>
                    <a class="btn btn-outline-primary btn-sm btn-anim" href="pags/login.php">Ir al Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- ================= CONTENIDO PRINCIPAL ================= -->
    <div class="container">
        <h1 class="text-center mb-4">Ejercicios de Programación Orientada a Objetos y Excepciones</h1>

        <?php if (!$estaLogueado): ?>
            <div class="alert alert-secondary border-secondary text-center mb-5">
                Estás navegando como invitado. <a href="pags/login.php" class="alert-link">Inicia sesión</a> para acceder a la gestión de usuarios y logs.
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Tarjeta 1: Calculadora Básica -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-primary card-glow card-glow-border-primary">
                    <div class="card-body">
                        <h5 class="card-title">1. Calculadora Básica</h5>
                        <p class="card-text text-secondary">Operaciones básicas usando Clases.</p>
                        <a href="pags/calculadora_basica.php" class="btn btn-outline-light btn-anim btn-hover-primary">Entrar</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 2: Calculadora Científica -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-warning card-glow card-glow-border-warning">
                    <div class="card-body">
                        <h5 class="card-title">2. Calculadora Científica</h5>
                        <p class="card-text text-secondary">Herencia de clases y raíces.</p>
                        <a href="pags/calculadora_cientifica.php" class="btn btn-outline-light btn-anim btn-hover-warning">Entrar</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 3: Mayoría de Edad -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-info card-glow card-glow-border-info">
                    <div class="card-body">
                        <h5 class="card-title">3. Mayoría de Edad</h5>
                        <p class="card-text text-secondary">Comprobación con formularios POST.</p>
                        <a href="pags/mayoria_edad.php" class="btn btn-outline-light btn-anim btn-hover-info">Entrar</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 4: Números Asc/Desc -->
            <div class="col-md-6 mb-4">
                <div class="card h-100 card-glow card-glow-border-orange" style="border-color: #fd7e14;">
                    <div class="card-body">
                        <h5 class="card-title">4. Números Asc/Desc</h5>
                        <p class="card-text text-secondary">Bucles aplicados a datos del usuario.</p>
                        <a href="pags/numeros.php" class="btn btn-outline-light btn-anim btn-hover-orange">Entrar</a>
                    </div>
                </div>
            </div>

            <!-- Tarjeta 5: Cambio de Contraseña (Solo Logueados) -->
            <?php if ($estaLogueado): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-success card-glow card-glow-border-success">
                        <div class="card-body">
                            <h5 class="card-title">5. Cambio de Contraseña</h5>
                            <p class="card-text text-secondary">Validación de contraseñas y sesiones.</p>
                            <a href="pags/cambio_password.php" class="btn btn-outline-light btn-anim btn-hover-success">Entrar</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- CARDS 6 Y 7 SOLO VISIBLES PARA ADMIN -->
            <?php if ($esAdmin): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-danger card-glow card-glow-border-danger">
                        <div class="card-body">
                            <h5 class="card-title">6. Logs del Sistema</h5>
                            <p class="card-text text-secondary">Consulta de registros (solo admin).</p>
                            <a href="PHP/ver_log.php" class="btn btn-outline-danger btn-anim btn-hover-danger">Ver Logs</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 mb-4">
                    <div class="card h-100 border-info card-glow card-glow-border-info">
                        <div class="card-body">
                            <h5 class="card-title">7. Gestión de Usuarios</h5>
                            <p class="card-text text-secondary">Administrar cuentas y roles de la BD.</p>
                            <a href="pags/admin_usuarios.php" class="btn btn-outline-info btn-anim btn-hover-info">Gestionar</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- ================= FOOTER ================= -->
    <footer class="text-center text-secondary py-3 mt-5">
        <small>App05 - Programación Orientada a Objetos y MariaDB</small>
    </footer>
</body>
</html>