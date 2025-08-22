<?php
session_start();
include __DIR__ . '/../includes/conectar_db.php';

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['administrador', 'empleado'])) {
    header('Location: ../index.php');
    exit();
}

$pedido_id = $_GET['id'] ?? null;

if (!$pedido_id || !is_numeric($pedido_id)) {
    header('Location: gestionar_pedidos.php');
    exit();
}

try {
    $sql_pedido = "SELECT p.id, u.nombre AS cliente, p.estado, p.total, p.fecha_creacion 
                   FROM pedidos p
                   JOIN users u ON p.usuario_id = u.id
                   WHERE p.id = :id";
    $stmt_pedido = $pdo->prepare($sql_pedido);
    $stmt_pedido->execute([':id' => $pedido_id]);
    $pedido = $stmt_pedido->fetch(PDO::FETCH_ASSOC);

    $sql_detalles = "SELECT dp.producto_id, pr.nombre, dp.cantidad, dp.precio 
                     FROM detalle_pedido dp
                     JOIN products pr ON dp.producto_id = pr.id
                     WHERE dp.pedido_id = :pedido_id";
    $stmt_detalles = $pdo->prepare($sql_detalles);
    $stmt_detalles->execute([':pedido_id' => $pedido_id]);
    $detalles = $stmt_detalles->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar los detalles del pedido: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Pedido</title>
    <?php include __DIR__ . '/../includes/enlaces_bootstrap.php'; ?>
</head>
<body>
    <header><?php include __DIR__ . '/../includes/header_admin.php'; ?></header>

    <div class="container mt-5">
        <h2>Detalle del Pedido</h2>

        <?php if ($pedido): ?>
            <p><strong>ID:</strong> <?php echo $pedido['id']; ?></p>
            <p><strong>Cliente:</strong> <?php echo htmlspecialchars($pedido['cliente']); ?></p>
            <p><strong>Estado:</strong> <?php echo htmlspecialchars($pedido['estado']); ?></p>
            <p><strong>Total:</strong> €<?php echo number_format($pedido['total'], 2); ?></p>
            <p><strong>Fecha:</strong> <?php echo $pedido['fecha_creacion']; ?></p>

            <h4>Productos:</h4>
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($detalles as $detalle): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($detalle['nombre']); ?></td>
                            <td><?php echo $detalle['cantidad']; ?></td>
                            <td>€<?php echo number_format($detalle['precio'], 2); ?></td>
                            <td>€<?php echo number_format($detalle['cantidad'] * $detalle['precio'], 2); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>No se encontró el pedido.</p>
        <?php endif; ?>
    </div>
</body>
</html>
