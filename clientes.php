<?php
require 'config.php'; 
?>
<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Clientes</title>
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
    align-items: center;
}

.navbar-custom ul li a {
    text-decoration: none !important;
    background: rgba(255,255,255,0.25);
    border: 1px solid rgba(255,255,255,0.35);
    padding: 8px 15px;
    border-radius: 8px;
    color: white;
}

/* BOTÓN NUEVO CLIENTE */
.btn-nuevo {
    background: rgba(255,255,255,0.35) !important;
    border: 1px solid rgba(255,255,255,0.50) !important;
    color: white !important;
    padding: 8px 18px !important;
    border-radius: 8px !important;
    font-weight: bold;
    text-decoration: none !important;
}

.btn-nuevo:hover {
    background: rgba(255,255,255,0.50) !important;
}

/* BOTONES EDITAR / ELIMINAR SUAVES */
.btn-edit {
    background: #c9e8c9 !important;      /* verde suave */
    border: 1px solid #a7d6a7 !important;
    color: #1e3d1e !important;
    padding: 6px 14px;
    border-radius: 6px;
    text-decoration: none !important;   /* ← QUITA LA RAYA */
}

.btn-edit:hover {
    background: #b5dbb5 !important;
}

.btn-delete {
    background: #f3c5c5 !important;      /* rojo suave */
    border: 1px solid #e0a8a8 !important;
    color: #5a1e1e !important;
    padding: 6px 14px;
    border-radius: 6px;
    text-decoration: none !important;   /* ← QUITA LA RAYA */
}

.btn-delete:hover {
    background: #ebbbbb !important;
}

/* TABLA */
.table-box {
    width: 90%;
    margin: 25px auto;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #d0d7e2;
    background: white;
    box-shadow: 0px 6px 14px rgba(0,0,0,0.10);
}

.table thead tr {
    background: #d8e5f3 !important;
    font-size: 17px;
}

.table tbody td {
    padding: 15px !important;
    font-size: 15px;
    color: #2b3647;
}

.table tbody tr {
    background: #f4f9ff;
}

.table tbody tr:nth-child(even) {
    background: #e9f3ff;
}

.table tbody tr:hover {
    background: #c7d8f3;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar-custom">
    <div class="logo">Clientes</div>
    <ul>
        <li><a href="index.php">Inventario</a></li>
        <li><a href="clientes.php">Clientes</a></li>
        <li><a href="kardex.php">Kardex</a></li>

        <!-- BOTÓN NUEVO CLIENTE -->
        <li><a href="cliente_form.php" class="btn-nuevo">Nuevo Cliente</a></li>

        <li><a href="logout.php">Salir</a></li>
    </ul>
</nav>


<h2 style="text-align:center; margin-top:25px;">Listado de Clientes</h2>

<div class="table-box">
<table class="table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Email</th>
            <th>Acción</th>
        </tr>
    </thead>
    <tbody>

    <?php
    $stmt = $pdo->query("SELECT * FROM clientes ORDER BY id DESC");
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)):
    ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nombre'] ?></td>
        <td><?= $row['telefono'] ?></td>
        <td><?= $row['email'] ?></td>
        <td>
            <a class="btn-edit" href="cliente_edit.php?id=<?= $row['id'] ?>">Editar</a>
            <a class="btn-delete" 
               href="cliente_delete.php?id=<?= $row['id'] ?>" 
               onclick="return confirm('¿Seguro de eliminar este cliente?')">
               Eliminar
            </a>
        </td>
    </tr>
    <?php endwhile; ?>

    </tbody>
</table>
</div>

</body>
</html>
