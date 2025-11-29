<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: index.php");
    exit();
}
require_once 'includes/db.php';

$total_productos = $conn->query("SELECT COUNT(*) FROM productos")->fetchColumn();
$total_categorias = $conn->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
$total_movimientos = $conn->query("SELECT COUNT(*) FROM movimientos")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard | JN Wireless</title>
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

<div style="position: absolute; top: 15px; right: 20px; font-size: 14px; color: #ccc; z-index: 100;">
  <strong>Usuario:</strong> <?php echo $_SESSION['usuario']; ?> |
  <span id="reloj"></span>
</div>


<div style="display: flex; justify-content: flex-end; padding: 10px 20px; background-color: #1c1c1c; font-size: 14px; color: #ccc;">
  Usuario: <?php echo $_SESSION['usuario']; ?> | <span id="reloj"></span>
</div>

    <?php include("includes/sidebar.php"); ?>

    <div class="main-content">
        <header>
            <h1></h1>
        </header>

        <div class="dashboard-wrapper">
        <h2 class="dashboard-title"><i class="fa-solid fa-gauge-high"></i> Panel de Control 📊</h2>
        <p class="dashboard-subtitle">Bienvenido, <strong>admin</strong>.</p>
        <div class="cards">
            <div class="card blue">
                <div class="icon">📱</div>
                <div class="count"><?php echo $total_productos; ?></div>
                <div class="label">Productos</div>
            </div>
            <div class="card green">
                <div class="icon">📁</div>
                <div class="count"><?php echo $total_categorias; ?></div>
                <div class="label">Categorías</div>
            </div>
            <div class="card orange">
                <div class="icon">🔄</div>
                <div class="count"><?php echo $total_movimientos; ?></div>
                <div class="label">Movimientos</div>
            </div>
                </div>
    </div>
  <script src="js/reloj.js"></script>
</body>
</html>
