<?php

$host = '127.0.0.1'; // FORZAMOS TCP/IP
$dbname = 'IAW';
$username = 'php';
$password = 'php_password';

try {
    // CONEXION PDO CON MariaDB
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // EXCEPCIONES EN CASO DE ERROR
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    
} catch (PDOException $e) {
    // SI EXISTE UN ERROR, MOSTRAMOS MENSAJE Y TERMINAMOS LA EJECUCION
    die("ERROR AL CONECTAR CONTRA LA BASE DE DATOS: " . $e->getMessage());
}
?>