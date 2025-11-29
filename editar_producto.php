<?php
require_once "includes/db.php";

$id = $_GET['id'];
$stmt = $conn->prepare("SELECT * FROM productos WHERE id = ?");
$stmt->execute([$id]);
$producto = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = $_POST['nombre'];
    $categoria = $_POST['categoria'];
    $stock = $_POST['stock'];
    $precio = $_POST['precio'];

    $stmt = $conn->prepare("UPDATE productos SET nombre=?, categoria=?, stock=?, precio=? WHERE id=?");
    $stmt->execute([$nombre, $categoria, $stock, $precio, $id]);

    header("Location: productos.php");
}
?>
<form method="post">
    <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required><br>
    <input type="text" name="categoria" value="<?= $producto['categoria'] ?>" required><br>
    <input type="number" name="stock" value="<?= $producto['stock'] ?>" required><br>
    <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" required><br>
    <button type="submit">Actualizar</button>
</form>
