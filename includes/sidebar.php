<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<div class="sidebar">
  <h2>📦 <span style="color: #00ffae">Inventario</span></h2>
  <ul>
    <li><a href="dashboard.php" class="<?= ($currentPage == 'dashboard.php') ? 'active' : '' ?>">📊 Dashboard</a></li>
    <li><a href="productos.php" class="<?= ($currentPage == 'productos.php') ? 'active' : '' ?>">🧾 Productos</a></li>
    <li><a href="categorias.php" class="<?= ($currentPage == 'categorias.php') ? 'active' : '' ?>">📁 Categorías</a></li>
    <li><a href="movimientos.php" class="<?= ($currentPage == 'movimientos.php') ? 'active' : '' ?>">🔁 Movimientos</a></li>
    <li><a href="historial.php" class="<?= ($currentPage == 'historial.php') ? 'active' : '' ?>">📝 historial</a></li>
  </ul>
  <a class="logout" href="logout.php">🚪 Cerrar sesión</a>
</div>
