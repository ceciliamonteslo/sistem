<?php
// config.php - Ajusta las credenciales según tu entorno
$db_host = '127.0.0.1';
$db_name = 'inventory_db';
$db_user = 'root';
$db_pass = ''; // Cambia esto si tu contraseña es distinta

$dsn = "mysql:host=$db_host;dbname=$db_name;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $db_user, $db_pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    echo 'Error conectando a la base de datos: ' . htmlspecialchars($e->getMessage());
    exit;
}
?>