<?php
require_once 'includes/db.php';
include 'includes/sidebar.php';

// Obtener productos para el select
$productosDisponibles = $conn->query("SELECT id, nombre FROM productos")->fetchAll(PDO::FETCH_ASSOC);

// Crear movimiento
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['crear'])) {
    $producto_id = $_POST['producto_id'];
    $tipo = $_POST['tipo'];
    $cantidad = $_POST['cantidad'];
    $fecha = date('Y-m-d');
    $stmt = $conn->prepare("INSERT INTO movimientos (producto_id, tipo, cantidad, fecha) VALUES (?, ?, ?, ?)");
    $stmt->execute([$producto_id, $tipo, $cantidad, $fecha]);

    // Actualizar stock del producto
    $stockQuery = $tipo === 'entrada' ? 
        "UPDATE productos SET stock = stock + ? WHERE id = ?" : 
        "UPDATE productos SET stock = stock - ? WHERE id = ?";
    $stmt = $conn->prepare($stockQuery);
    $stmt->execute([$cantidad, $producto_id]);

    header("Location: movimientos.php");
    exit();
}

// Editar movimiento
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['editar'])) {
    $id = $_POST['id'];
    $producto_id = $_POST['producto_id'];
    $tipo = $_POST['tipo'];
    $cantidad = $_POST['cantidad'];

    $stmt = $conn->prepare("UPDATE movimientos SET producto_id=?, tipo=?, cantidad=? WHERE id=?");
    $stmt->execute([$producto_id, $tipo, $cantidad, $id]);
    header("Location: movimientos.php");
    exit();
}

// Eliminar movimiento
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];
    $stmt = $conn->prepare("DELETE FROM movimientos WHERE id=?");
    $stmt->execute([$id]);
    header("Location: movimientos.php");
    exit();
}

$movimientos = $conn->query("SELECT m.*, p.nombre AS producto_nombre FROM movimientos m JOIN productos p ON m.producto_id = p.id ORDER BY fecha DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Movimientos</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/movimientos.css">
</head>
<body>
<div class="main-content">
    <h2>📦 Movimientos</h2>

    <form class="formulario-producto" method="post">
        <h3>➕ Registrar Movimiento</h3>
        <select name="producto_id" required>
            <option value="">-- Seleccionar producto --</option>
            <?php foreach ($productosDisponibles as $producto): ?>
                <option value="<?= $producto['id'] ?>"><?= $producto['nombre'] ?></option>
            <?php endforeach; ?>
        </select>
        <select name="tipo" required>
            <option value="">-- Tipo de movimiento --</option>
            <option value="entrada">Entrada</option>
            <option value="salida">Salida</option>
        </select>
        <input type="number" name="cantidad" placeholder="Cantidad" required>
        <button type="submit" name="crear">Registrar Movimiento</button>
    </form>

    <table class="tabla-productos">
        <thead>
            <tr>
                <th>ID</th>
                <th>Producto</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($movimientos as $mov): ?>
                <tr>
                    <td><?= $mov['id'] ?></td>
                    <td><?= $mov['producto_nombre'] ?></td>
                    <td><?= ucfirst($mov['tipo']) ?></td>
                    <td><?= $mov['cantidad'] ?></td>
                    <td><?= $mov['fecha'] ?></td>
                    <td class="acciones">
                        <a href="?editar_id=<?= $mov['id'] ?>" class="editar">✏️</a>
                        <a href="?eliminar=<?= $mov['id'] ?>" class="eliminar" onclick="return confirm('¿Eliminar movimiento?')">🗑️</a>
                    </td>
                </tr>
                <?php if (isset($_GET['editar_id']) && $_GET['editar_id'] == $mov['id']): ?>
                <tr>
                    <td colspan="6">
                        <form class="editar-form" method="post">
                            <h4 style="color:#00e676;">Editar Movimiento ID <?= $mov['id'] ?></h4>
                            <input type="hidden" name="id" value="<?= $mov['id'] ?>">
                            <select name="producto_id" required>
                                <?php foreach ($productosDisponibles as $producto): ?>
                                    <option value="<?= $producto['id'] ?>" <?= $producto['id'] == $mov['producto_id'] ? 'selected' : '' ?>>
                                        <?= $producto['nombre'] ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <select name="tipo" required>
                                <option value="entrada" <?= $mov['tipo'] === 'entrada' ? 'selected' : '' ?>>Entrada</option>
                                <option value="salida" <?= $mov['tipo'] === 'salida' ? 'selected' : '' ?>>Salida</option>
                            </select>
                            <input type="number" name="cantidad" value="<?= $mov['cantidad'] ?>" required>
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
