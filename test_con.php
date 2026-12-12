<?php
require_once 'PHP/includes/db.php';

if (isset($pdo)) {
    echo "<h1>✅ ¡Conexión exitosa a MariaDB!</h1>";
} else {
    echo "<h1>❌ Error de conexión.</h1>";
}
?>