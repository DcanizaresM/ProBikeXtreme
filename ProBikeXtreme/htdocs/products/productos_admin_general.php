<?php
// Iniciar sesión
session_start();

// Verificamos si el usuario está autenticado como administrador
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['administrador', 'empleado'])) {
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
    $filtro_categoria = $_GET['categoria'] ?? '';
    $filtro_estado = $_GET['estado'] ?? '';

    try {
        // Consulta dinámica con filtros
        $sql = "SELECT p.*, c.nombre AS categoria_nombre 
                FROM products p 
                LEFT JOIN categories c ON p.categoria_id = c.id 
                WHERE 1";

        $parametros = [];
        if (!empty($filtro_nombre)) {
            $sql .= " AND p.nombre LIKE :nombre";
            $parametros[':nombre'] = '%' . $filtro_nombre . '%';
        }
        if (!empty($filtro_categoria)) {
            $sql .= " AND p.categoria_id = :categoria_id";
            $parametros[':categoria_id'] = $filtro_categoria;
        }
        if (!empty($filtro_estado)) {
            $sql .= " AND p.estado = :estado";
            $parametros[':estado'] = $filtro_estado;
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($parametros);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $message = "Error al buscar productos: " . $e->getMessage();
    }
}

// Obtenemos categorías para el filtro
try {
    $sql_categorias = "SELECT * FROM categories";
    $categorias = $pdo->query($sql_categorias)->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $message = "Error al obtener categorías: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestionar Productos</title>
    <?php include __DIR__ . '/../includes/enlaces_bootstrap.php'; ?>
</head>
<body>
    <header>
        <?php include __DIR__ . '/../includes/header_admin.php'; ?>
    </header>

    <div class="container mt-5">
        <h2 class="text-center mb-4">Gestión de Productos</h2>

        <!-- Mensaje -->
        <?php if (!empty($message)): ?>
            <div class="alert alert-warning"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <!-- Formulario de Búsqueda -->
<form method="GET" class="row g-3 mb-4">
    <div class="col-md-4">
        <input type="text" name="nombre" class="form-control" placeholder="Nombre del producto" value="<?php echo htmlspecialchars($filtro_nombre ?? ''); ?>">
    </div>
    <div class="col-md-4">
        <select name="categoria" class="form-select">
            <option value="">-- Categoría --</option>
            <?php foreach ($categorias as $categoria): ?>
                <?php if ($categoria['parent_id'] === NULL): // Categoría principal ?>
                    <optgroup label="<?php echo htmlspecialchars($categoria['nombre']); ?>">
                        <?php foreach ($categorias as $subcategoria): ?>
                            <?php if ($subcategoria['parent_id'] === $categoria['id']): ?>
                                <option value="<?php echo $subcategoria['id']; ?>" <?php echo ($filtro_categoria == $subcategoria['id']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($subcategoria['nombre']); ?>
                                </option>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </optgroup>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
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
        <a href="/products/registrar_admin_producto.php" class="btn btn-second-color">Registrar Producto</a>
    </div>
</form>

        <!-- Tabla de Productos -->
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($resultados)): ?>
                    <?php foreach ($resultados as $producto): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($producto['id']); ?></td>
                            <td><?php echo htmlspecialchars($producto['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($producto['categoria_nombre']); ?></td>
                            <td><?php echo number_format($producto['precio'], 2); ?> €</td>
                            <td><?php echo htmlspecialchars($producto['estado']); ?></td>
                            <td>
                                <a href="/products/editar_admin_producto.php?id=<?php echo $producto['id']; ?>" class="btn btn-warning btn-sm">Editar</a>
                                <a href="/products/borrar_admin_producto.php?id=<?php echo $producto['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Estás seguro de dar de baja este producto?');">Baja</a>
                                <?php if ($producto['estado'] === 'inactivo'): ?>
                                <a href="/products/alta_admin_producto.php?id=<?php echo $producto['id']; ?>" class="btn btn-success btn-sm" onclick="return confirm('¿Estás seguro de dar de alta este producto?');">Alta</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6" class="text-center">No se encontraron productos.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Botón de Volver -->
        <div class="text-end mt-4 mb-4">
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'administrador'): ?>
            <a href="../administrador/index_administrador.php" class="btn btn-secondary" style="font-weight: bold; font-size: 14px;">Volver al Panel de Administrador</a>
            <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'empleado'): ?>
            <a href="../empleado/index_empleado.php" class="btn btn-secondary" style="font-weight: bold; font-size: 14px;">Volver al Panel de Empleado</a>
            <?php endif; ?>
        </div>

    <?php include __DIR__ . '/../includes/footer.php'; ?>
</body>
</html>
