<?php
require_once 'includes/db.php';
include 'includes/sidebar.php';

// Crear categoría
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $stmt = $conn->prepare("INSERT INTO categorias (nombre, descripcion) VALUES (?, ?)");
    $stmt->execute([$nombre, $descripcion]);
    header("Location: categorias.php");
    exit();
}

// Editar categoría
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $descripcion = $_POST['descripcion'];
    $stmt = $conn->prepare("UPDATE categorias SET nombre=?, descripcion=? WHERE id=?");
    $stmt->execute([$nombre, $descripcion, $id]);
    header("Location: categorias.php");
    exit();
}

// Eliminar categoría
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM categorias WHERE id=?");
    $stmt->execute([$id]);
    header("Location: categorias.php");
    exit();
}

$categorias = $conn->query("SELECT * FROM categorias ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/productos.css">
</head>
<body>
<div class="main-content">
    <h2>📁 Categorías</h2>

    <!-- Formulario para agregar -->
    <form class="formulario-producto" method="post">
        <h3>➕ Agregar nueva categoría</h3>
        <input type="text" name="nombre" placeholder="Nombre de categoría" required>
        <input type="text" name="descripcion" placeholder="Descripción" required>
        <button type="submit" name="crear">Agregar Categoría</button>
    </form>

    <!-- Tabla -->
    <table class="tabla-productos">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categorias as $categoria): ?>
                <tr>
                    <td><?= $categoria['id'] ?></td>
                    <td><?= $categoria['nombre'] ?></td>
                    <td><?= $categoria['descripcion'] ?></td>
                    <td class="acciones">
                        <a href="?editar_id=<?= $categoria['id'] ?>" class="editar">✏️</a>
                        <a href="?eliminar=<?= $categoria['id'] ?>" class="eliminar" onclick="return confirm('¿Eliminar categoría?')">🗑️</a>
                    </td>
                </tr>
                <?php if (isset($_GET['editar_id']) && $_GET['editar_id'] == $categoria['id']): ?>
                <tr>
                    <td colspan="4">
                        <form class="editar-form" method="post">
                            <h4 style="color:#00e676;">Editar Categoría ID <?= $categoria['id'] ?></h4>
                            <input type="hidden" name="id" value="<?= $categoria['id'] ?>">
                            <input type="text" name="nombre" value="<?= $categoria['nombre'] ?>" required>
                            <input type="text" name="descripcion" value="<?= $categoria['descripcion'] ?>" required>
                            <button type="submit" name="editar">Guardar Cambios</button>
                        </form>
                    </td>
                </tr>
                <?php endif; ?>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
