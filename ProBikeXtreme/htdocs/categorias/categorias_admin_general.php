<?php
// Iniciar sesión
session_start();

// Verificar si el usuario está autenticado como administrador
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrador') {
    header('Location: ../index.php');
    exit();
}

// Incluir conexión a la base de datos
include __DIR__ . '/../includes/conectar_db.php';

// Variables para filtros
$filtro_nombre = $_GET['nombre'] ?? '';
$filtro_estado = $_GET['estado'] ?? '';

// Obtener las categorías aplicando filtros
try {
    $sql = "SELECT * FROM categories WHERE 1";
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
    $categorias = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener las categorías: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Categorías</title>
    <?php include __DIR__ . '/../includes/enlaces_bootstrap.php'; ?>
</head>

<body class="d-flex flex-column min-vh-100">
    <?php include __DIR__ . '/../includes/header_admin.php'; ?>

    <div class="container mt-5 flex-grow-1">
        <h2 class="text-center mb-4">Gestión de Categorías</h2>

        <!-- Formulario de búsqueda -->
        <form method="GET" class="row g-3 mb-4">
            <div class="col-md-6">
                <input type="text" name="nombre" class="form-control" placeholder="Nombre de la categoría" value="<?php echo htmlspecialchars($filtro_nombre); ?>">
            </div>
            <div class="col-md-4">
                <select name="estado" class="form-select">
                    <option value="">-- Estado --</option>
                    <option value="activo" <?php echo $filtro_estado === 'activo' ? 'selected' : ''; ?>>Activo</option>
                    <option value="inactivo" <?php echo $filtro_estado === 'inactivo' ? 'selected' : ''; ?>>Inactivo</option>
                </select>
            </div>
           <div class="col-md-12 text-end">
                <button type="submit" class="btn btn-first-color">Buscar</button>
                <a href="/categorias/registrar_admin_categorias.php" class="btn btn-second-color">Registrar Categoría</a>
            </div>

        <!-- Tabla de categorías -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
    <?php if (!empty($categorias)): ?>
        <?php foreach ($categorias as $categoria): ?>
            <tr>
                <td><?php echo htmlspecialchars($categoria['id']); ?></td>
                <td><?php echo htmlspecialchars($categoria['nombre']); ?></td>
                <td><?php echo htmlspecialchars($categoria['estado']); ?></td>
                <td>
                    <a href="/categorias/editar_admin_categorias.php?id=<?php echo $categoria['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                    <a href="/categorias/borrar_admin_categorias.php?id=<?php echo $categoria['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de dar de baja esta categoría?');">Baja</a>
                    <?php if ($categoria['estado'] === 'inactivo'): ?>
                        <a href="/categorias/alta_admin_categorias.php?id=<?php echo $categoria['id']; ?>" class="btn btn-success btn-sm ms-2" onclick="return confirm('¿Estás seguro de dar de alta esta categoría?');">Alta</a>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="4" class="text-center">No hay categorías registradas.</td>
        </tr>
    <?php endif; ?>
</tbody>


        </table>
        <div class="text-end mt-4 mb-4">
            <a href="../administrador/index_administrador.php" class="btn btn-secondary">Volver al Panel de Administrador</a>
        </div>
    </div>

    <footer class="bg-dark text-white text-center py-3 mt-auto">
        <?php include __DIR__ . '/../includes/footer.php'; ?>
    </footer>
</body>

</html>
