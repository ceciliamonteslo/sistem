<?php
require 'config.php';
require 'auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nombre = $_POST['nombre'];
    $telefono = $_POST['telefono'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("INSERT INTO clientes (nombre, telefono, email) VALUES (?, ?, ?)");
    $stmt->execute([$nombre, $telefono, $email]);

    header("Location: clientes.php?msg=created");
    exit;
} 
else {
    echo "Acceso no permitido.";
}
?>
