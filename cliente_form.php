<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $email = $_POST['email'] ?? '';

    $stmt = $pdo->prepare("INSERT INTO clientes (nombre, telefono, email) VALUES (?, ?, ?)");
    $stmt->execute([$nombre, $telefono, $email]);

    header("Location: clientes.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nuevo Cliente</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    background: #e9ecf3;
    font-family: "Segoe UI", sans-serif;
}

/* NAV */
.navbar-custom {
    background: #b8c7d6;
    padding: 15px 25px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar-custom .logo {
    font-size: 22px;
    font-weight: bold;
    color: white;
}

.navbar-custom ul {
    list-style: none;
    display: flex;
    gap: 20px;
}

.navbar-custom ul li a {
    text-decoration: none;
    background: rgba(255,255,255,0.25);
    border: 1px solid rgba(255,255,255,0.35);
    padding: 8px 15px;
    border-radius: 8px;
    color: white;
}

.navbar-custom ul li a:hover {
    background: rgba(255,255,255,0.40);
}

/* Botón nuevo */
.btn-new {
    background: #6fa8dc;
    color: white !important;
    padding: 10px 18px;
    border-radius: 10px;
}

.btn-new:hover {
    background: #5a92c8;
}

/* Formulario */
.form-box {
    width: 450px;
    margin: 40px auto;
    padding: 25px;
    border-radius: 18px;
    background: white;
    box-shadow: 0px 6px 14px rgba(0,0,0,0.12);
}

.form-control {
    margin-bottom: 15px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar-custom">
    <div class="logo">Nuevo Cliente</div>
    <ul>
        <li><a href="index.php">Inventario</a></li>
        <li><a href="clientes.php">Clientes</a></li>
        <li><a href="kardex.php">Kardex</a></li>
        <li><a href="logout.php">Salir</a></li>
    </ul>
</nav>

<div class="form-box">
    <h3 style="text-align:center; margin-bottom:20px;">Registrar Cliente</h3>

    <form method="POST">
        <label>Nombre:</label>
        <input class="form-control" type="text" name="nombre" required>

        <label>Teléfono:</label>
        <input class="form-control" type="text" name="telefono">

        <label>Email:</label>
        <input class="form-control" type="email" name="email">

        <button class="btn btn-primary w-100" type="submit">Guardar</button>
    </form>
</div>

</body>
</html>
