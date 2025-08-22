<?php
// Iniciar sesión
session_start();

// Verificar si el usuario es administrador
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrador') {
    header('Location: ../index.php');
    exit();
}

// Incluir conexión a la base de datos
include __DIR__ . '/../includes/conectar_db.php';

// Inicializar mensaje
$message = '';
$resultados = [];

// Procesar formulario de búsqueda
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $filtro_nombre = $_GET['nombre'] ?? '';
    $filtro_estado = $_GET['estado'] ?? '';

    try {
        // Consulta dinámica con filtros
        $sql = "SELECT * FROM users WHERE role = 'empleado'";

        $parametros = [];
        if (!empty($filtro_nombre)) {
            $sql .= " AND nombre LIKE :nombre";
            $parametros[':nombre'] = '%' . $filtro_nombre . '%';
        }
        if (!empty($filtro_estado)) {
            $sql .= " AND estado = :estado";
            $parametros[':estado'] = $filtro_estado;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Error al buscar empleados: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Empleados</title>
    <?php include __DIR__ . '/../includes/enlaces_bootstrap.php'; ?>
</head>
<body>
    <header>
        <?php include __DIR__ . '/../includes/header_admin.php'; ?>
    </header>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Gestión de Empleados</h2>

        <!-- Mensaje -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-warning"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- Formulario de Búsqueda -->
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-6">
                <input type="text" name="nombre" class="form-control" placeholder="Nombre del empleado" value="<?php echo htmlspecialchars($filtro_nombre ?? ''); ?>">
            </div>
            <div class="col-md-4">
                <select name="estado" class="form-select">
                    <option value="">-- Estado --</option>
                    <option value="activo" <?php echo ($filtro_estado === 'activo') ? 'selected' : ''; ?>>Activo</option>
                    <option value="inactivo" <?php echo ($filtro_estado === 'inactivo') ? 'selected' : ''; ?>>Inactivo</option>
                </select>
            </div>
            
        </form>

        <div class="col-md-12 text-end">
            <button type="submit" class="btn btn-first-color">Buscar</button>
            <a href="/empleado/registrar_admin_empleado.php" class="btn btn-second-color">Registrar Empleado</a>
        </div>

        <!-- Tabla de Empleados -->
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
                    <?php foreach ($resultados as $empleado): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($empleado['id']); ?></td>
                            <td><?php echo htmlspecialchars($empleado['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($empleado['email']); ?></td>
                            <td><?php echo htmlspecialchars($empleado['estado']); ?></td>
                            <td>
                                <a href="/empleado/editar_admin_empleado.php?id=<?php echo $empleado['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <?php if ($empleado['estado'] === 'activo'): ?>
                                <a href="/empleado/borrar_admin_empleado.php?id=<?php echo $empleado['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de dar de baja este empleado?');">Baja</a>
                                <?php endif; ?>
                                <?php if ($empleado['estado'] === 'inactivo'): ?>
                                    <a href="/empleado/alta_admin_empleado.php?id=<?php echo $empleado['id']; ?>" class="btn btn-success btn-sm">Alta</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="text-center">No se encontraron empleados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Botón de Volver -->
        <div class="text-end mt-4 mb-4">
            <a href="../administrador/index_administrador.php" class="btn btn-secondary">Volver al Panel de Administrador</a>
        </div>
    </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
