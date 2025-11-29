<?php
require_once "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $stock = $_POST['stock'];
    $precio = $_POST['precio'];

    $stmt = $conn->prepare("INSERT INTO productos (nombre, categoria, stock, precio) VALUES (?, ?, ?, ?)");
    $stmt->execute([$nombre, $categoria, $stock, $precio]);

    header("Location: productos.php");
}
?>
<form method="post">
    <input type="text" name="nombre" placeholder="Nombre" required><br>
    <input type="text" name="categoria" placeholder="Categoría" required><br>
    <input type="number" name="stock" placeholder="Stock" required><br>
    <input type="number" step="0.01" name="precio" placeholder="Precio" required><br>
    <button type="submit">Agregar</button>
</form>
