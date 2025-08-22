<?php
// Iniciar sesión
session_start();

// Verificamos si el usuario está autenticado como administrador
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrador') {
    header('Location: ../index.php');
    exit();
}

// Incluimos conexión a la base de datos
include __DIR__ . '/../includes/conectar_db.php';

// Variables para mensajes y resultados
$message = '';
$resultados = [];

// Procesamos formulario de búsqueda
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $filtro_nombre = $_GET['nombre'] ?? '';
    $filtro_email = $_GET['email'] ?? '';
    $filtro_estado = $_GET['estado'] ?? '';

    try {
        // Consulta dinámica con filtros
        $sql = "SELECT * FROM users WHERE role = 'cliente'";
        $parametros = [];
        if (!empty($filtro_nombre)) {
            $sql .= " AND nombre LIKE :nombre";
            $parametros[':nombre'] = '%' . $filtro_nombre . '%';
        }
        if (!empty($filtro_email)) {
            $sql .= " AND email LIKE :email";
            $parametros[':email'] = '%' . $filtro_email . '%';
        }
        if (!empty($filtro_estado)) {
            $sql .= " AND estado = :estado";
            $parametros[':estado'] = $filtro_estado;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Error al buscar clientes: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Clientes</title>
    <?php include __DIR__ . '/../includes/enlaces_bootstrap.php'; ?>
</head>
<body>
    <?php include __DIR__ . '/../includes/header_admin.php'; ?>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Gestión de Clientes</h2>

        <!-- Mensaje -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-warning"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- Formulario de Búsqueda -->
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="nombre" class="form-control" placeholder="Nombre del cliente" value="<?php echo htmlspecialchars($filtro_nombre ?? ''); ?>">
            </div>
            <div class="col-md-4">
                <input type="email" name="email" class="form-control" placeholder="Email del cliente" value="<?php echo htmlspecialchars($filtro_email ?? ''); ?>">
            </div>
            <div class="col-md-4">
                <select name="estado" class="form-select">
                    <option value="">-- Estado --</option>
                    <option value="activo" <?php echo ($filtro_estado === 'activo') ? 'selected' : ''; ?>>Activo</option>
                    <option value="inactivo" <?php echo ($filtro_estado === 'inactivo') ? 'selected' : ''; ?>>Inactivo</option>
                </select>
            </div>
            <div class="col-md-12 text-end">
                <button type="submit" class="btn btn-first-color">Buscar</button>
                <a href="registrar_admin_clientes.php" class="btn btn-second-color">Registrar Cliente</a>
            </div>
        </form>

        <!-- Tabla de Clientes -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Email</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($resultados)): ?>
                    <?php foreach ($resultados as $cliente): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($cliente['id']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['email']); ?></td>
                            <td><?php echo htmlspecialchars($cliente['estado']); ?></td>
                            <td>
                                <a href="/cliente/editar_admin_clientes.php?id=<?php echo $cliente['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/cliente/borrar_admin_clientes.php?id=<?php echo $cliente['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de desactivar este cliente?');">Baja</a>

                                <?php if ($cliente['estado'] === 'inactivo'): ?>
                                <a href="/cliente/alta_admin_clientes.php?id=<?php echo $cliente['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('¿Estás seguro de activar este cliente?');">Alta</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No se encontraron clientes.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <div class="text-end mt-4 mb-4">
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'administrador'): ?>
            <a href="../administrador/index_administrador.php" class="btn btn-secondary" style="font-weight: bold; font-size: 14px;">Volver al Panel de Administrador</a>
            <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'empleado'): ?>
            <a href="../empleado/index_empleado.php" class="btn btn-secondary" style="font-weight: bold; font-size: 14px;">Volver al Panel de Empleado</a>
            <?php endif; ?>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
