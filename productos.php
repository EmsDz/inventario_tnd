<?php
require_once 'includes/db.php';
include 'includes/sidebar.php';

// Obtener lista de categorías
$categorias_disponibles = $conn->query("SELECT id, nombre FROM categorias")->fetchAll(PDO::FETCH_ASSOC);

// Crear producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $nombre = $_POST['nombre'];
    $categoria_id = $_POST['categoria'];
    $stock = $_POST['stock'];
    $precio = $_POST['precio'];
    $fecha = date('Y-m-d');

    $stmt = $conn->prepare("INSERT INTO productos (nombre, categoria_id, stock, precio, fecha_ingreso) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$nombre, $categoria_id, $stock, $precio, $fecha]);

    header("Location: productos.php");
    exit();
}

// Editar producto
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    $id = $_POST['id'];
    $nombre = $_POST['nombre'];
    $categoria_id = $_POST['categoria'];
    $stock = $_POST['stock'];
    $precio = $_POST['precio'];

    $stmt = $conn->prepare("UPDATE productos SET nombre=?, categoria_id=?, stock=?, precio=? WHERE id=?");
    $stmt->execute([$nombre, $categoria_id, $stock, $precio, $id]);

    header("Location: productos.php");
    exit();
}

// Eliminar producto
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM productos WHERE id=?");
    $stmt->execute([$id]);
    header("Location: productos.php");
    exit();
}

// Obtener productos con nombre de categoría
$productos = $conn->query("
    SELECT p.*, c.nombre AS categoria_nombre 
    FROM productos p
    JOIN categorias c ON p.categoria_id = c.id
    ORDER BY p.id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/productos.css">
</head>
<body>
<div class="main-content">
    <h2>🧾 Productos</h2>

    <form class="formulario-producto" method="post">
        <h3>➕ Agregar nuevo producto</h3>
        <input type="text" name="nombre" placeholder="Nombre" required>
        <select name="categoria" required>
            <option value="">-- Seleccionar categoría --</option>
            <?php foreach ($categorias_disponibles as $cat): ?>
                <option value="<?= $cat['id'] ?>"><?= $cat['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
        <input type="number" name="stock" placeholder="Stock" required>
        <input type="number" step="0.01" name="precio" placeholder="Precio" required>
        <button type="submit" name="crear">Agregar Producto</button>
    </form>

    <table class="tabla-productos">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Stock</th>
                <th>Precio</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
<script>
    function exportarPDF() {
        const elemento = document.querySelector(".tabla-productos");
        const opciones = {
            margin:       0.5,
            filename:     'Productos-stock.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2 },
            jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
        };
        html2pdf().set(opciones).from(elemento).save();
    }
</script>
        <tbody>
        <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?= $producto['id'] ?></td>
                <td><?= $producto['nombre'] ?></td>
                <td><?= $producto['categoria_nombre'] ?></td>
                <td><?= $producto['stock'] ?></td>
                <td>RD$ <?= number_format($producto['precio'], 2) ?></td>
                <td><?= $producto['fecha_ingreso'] ?></td>
                <td class="acciones">
                    <a href="?editar_id=<?= $producto['id'] ?>" class="editar">✏️</a>
                    <a href="?eliminar=<?= $producto['id'] ?>" class="eliminar" onclick="return confirm('¿Eliminar producto?')">🗑️</a>
                </td>
            </tr>
            <?php if (isset($_GET['editar_id']) && $_GET['editar_id'] == $producto['id']): ?>
            <tr>
                <td colspan="7">
                    <form class="editar-form" method="post">
                        <h4 style="color:#00e676;">Editar Producto ID <?= $producto['id'] ?></h4>
                        <input type="hidden" name="id" value="<?= $producto['id'] ?>">
                        <input type="text" name="nombre" value="<?= $producto['nombre'] ?>" required>
                        <select name="categoria" required>
                            <?php foreach ($categorias_disponibles as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= $cat['id'] == $producto['categoria_id'] ? 'selected' : '' ?>>
                                    <?= $cat['nombre'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <input type="number" name="stock" value="<?= $producto['stock'] ?>" required>
                        <input type="number" step="0.01" name="precio" value="<?= $producto['precio'] ?>" required>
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
