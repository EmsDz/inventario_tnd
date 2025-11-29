<?php
require_once "includes/db.php";

$id = $_GET['id'];
$stmt = $conn->prepare("DELETE FROM productos WHERE id = ?");
$stmt->execute([$id]);

header("Location: productos.php");
?>
