<?php
require_once 'includes/db.php';
include 'includes/sidebar.php';

$productos = $conn->query("SELECT id, nombre FROM productos")->fetchAll(PDO::FETCH_ASSOC);
$historial = [];

$producto_id = $_GET['producto_id'] ?? '';
$tipo = $_GET['tipo'] ?? '';
$fecha_inicio = $_GET['fecha_inicio'] ?? '';
$fecha_fin = $_GET['fecha_fin'] ?? '';
$descripcion = $_GET['descripcion'] ?? '';

// Construir la consulta dinámica
$condiciones = [];
$params = [];

if ($producto_id !== '') {
    $condiciones[] = "m.producto_id = ?";
    $params[] = $producto_id;
}

if ($tipo !== '') {
    $condiciones[] = "m.tipo = ?";
    $params[] = $tipo;
}

if ($fecha_inicio !== '') {
    $condiciones[] = "m.fecha >= ?";
    $params[] = $fecha_inicio;
}

if ($fecha_fin !== '') {
    $condiciones[] = "m.fecha <= ?";
    $params[] = $fecha_fin;
}

if ($descripcion !== '') {
    $condiciones[] = "m.descripcion LIKE ?";
    $params[] = "%" . $descripcion . "%";
}

$whereClause = $condiciones ? "WHERE " . implode(" AND ", $condiciones) : "";

$stmt = $conn->prepare("
    SELECT m.id, m.tipo, m.cantidad, m.descripcion, m.fecha,
           p.nombre AS producto_nombre
    FROM movimientos m
    JOIN productos p ON m.producto_id = p.id
    $whereClause
    ORDER BY m.fecha ASC
");
$stmt->execute($params);
$movimientos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stock = 0;
foreach ($movimientos as $mov) {
    if ($mov['tipo'] === 'entrada') {
        $stock += $mov['cantidad'];
    } else {
        $stock -= $mov['cantidad'];
    }
    $mov['stock_acumulado'] = $stock;
    $historial[] = $mov;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de Stock</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <link rel="stylesheet" href="css/productos.css"> 
    <link rel="stylesheet" href="css/historial.css"> 
</head>
<body>
<div class="main-content">
    <h2>📊 Historial de Stock</h2>

    <form class="formulario-filtros" method="get">
        <select name="producto_id">
            <option value="">-- Seleccionar Producto --</option>
            <?php foreach ($productos as $prod): ?>
                <option value="<?= $prod['id'] ?>" <?= $producto_id == $prod['id'] ? 'selected' : '' ?>>
                    <?= $prod['nombre'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="tipo">
            <option value="">-- Tipo --</option>
            <option value="entrada" <?= $tipo === 'entrada' ? 'selected' : '' ?>>Entrada</option>
            <option value="salida" <?= $tipo === 'salida' ? 'selected' : '' ?>>Salida</option>
        </select>

        <input type="date" name="fecha_inicio" value="<?= $fecha_inicio ?>">
        <input type="date" name="fecha_fin" value="<?= $fecha_fin ?>">
        <input type="text" name="descripcion" placeholder="Buscar descripción..." value="<?= htmlspecialchars($descripcion) ?>">

        <button type="submit">🔍 Filtrar</button>
        <a href="historial.php" style="margin-left:10px;">🔄 Restablecer</a>
    </form>

    <?php if (!empty($historial)): ?>
    <table class="tabla-productos">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Producto</th>
                <th>Tipo</th>
                <th>Cantidad</th>
                <th>Descripción</th>
                <th>Fecha</th>
                <th>Stock Acumulado</th>
            </tr>
        </thead>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.9.2/html2pdf.bundle.min.js"></script>
<script>
    function exportarPDF() {
        const elemento = document.querySelector(".tabla-productos");
        const opciones = {
            margin:       0.5,
            filename:     'historial-stock.pdf',
            image:        { type: 'jpeg', quality: 0.98 },
            html2canvas:  { scale: 2 },
            jsPDF:        { unit: 'in', format: 'letter', orientation: 'landscape' }
        };
        html2pdf().set(opciones).from(elemento).save();
    }
</script>

        <tbody>
            <?php foreach ($historial as $h): ?>
            <tr>
                <td><?= $h['id'] ?></td>
                <td><?= $h['producto_nombre'] ?></td>
                <td><?= ucfirst($h['tipo']) ?></td>
                <td><?= $h['cantidad'] ?></td>
                <td><?= $h['descripcion'] ?></td>
                <td><?= $h['fecha'] ?></td>
                <td><?= $h['stock_acumulado'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <button onclick="exportarPDF()" class="btn-exportar">📄 Exportar a PDF</button>
    <?php elseif ($producto_id !== '' || $tipo !== '' || $fecha_inicio !== '' || $fecha_fin !== '' || $descripcion !== ''): ?>
        <p>No hay movimientos para los filtros seleccionados.</p>
    <?php endif; ?>
</div>
</body>
</html>
