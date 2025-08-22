<?php
// Iniciar sesión
session_start();

// Incluimos conexión a la base de datos
include __DIR__ . '/../includes/conectar_db.php';

// Verificamos si el usuario es administrador
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['administrador', 'empleado'])) {
    header('Location: ../index.php');
    exit();
}

// Obtenemos todos los clientes y sus pedidos
try {
    $sql = "SELECT u.id AS cliente_id, u.nombre AS cliente_nombre, u.email, 
                   COUNT(p.id) AS total_pedidos, 
                   COALESCE(SUM(p.total), 0) AS total_gastado
            FROM users u
            LEFT JOIN pedidos p ON u.id = p.usuario_id
            WHERE u.role = 'cliente'
            GROUP BY u.id
            ORDER BY u.nombre";
    $stmt = $pdo->query($sql);
    $clientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al cargar los datos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Pedidos - Administrador</title>
    <?php include __DIR__ . '/../includes/enlaces_bootstrap.php'; ?>
</head>

<body>
    <!-- Header -->
    <header>
        <?php include __DIR__ . '/../includes/header_admin.php'; ?>
    </header>

    <!-- Contenido principal -->
    <div class="container mt-5">
        <h2 class="mb-4">Gestión de Pedidos - General</h2>

        <?php if (!empty($clientes)): ?>
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>ID Cliente</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Total Pedidos</th>
                        <th>Total Gastado (€)</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clientes as $cliente): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($cliente['cliente_id']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['cliente_nombre']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['total_pedidos']); ?></td>
                            <td>€<?php echo number_format($cliente['total_gastado'], 2); ?></td>
                            <td>
                                <a href="/pedidos/detalle_admin_pedidos.php?cliente_id=<?php echo $cliente['cliente_id']; ?>" class="btn btn-second-color btn-sm">Ver Pedidos</a>

                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="text-center">No hay clientes registrados con pedidos en este momento.</p>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <footer>
        <?php include __DIR__ . '/../includes/footer.php'; ?>
    </footer>
</body>

</html>
