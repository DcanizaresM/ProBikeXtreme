<?php
// Iniciar sesión
session_start();

// Incluir la conexión a la base de datos
include __DIR__ . '/includes/conectar_db.php';

// Inicializamos variables
$categoria_id = $_GET['categoria'] ?? null; // Obtener la categoría seleccionada de la URL
$productos = [];

// Consultamos productos
try {
    if ($categoria_id) {
        // Consultar productos por categoría
        $sql = "SELECT * FROM products WHERE categoria_id = :categoria_id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':categoria_id' => $categoria_id]);
    } else {
        // Consultamos todos los productos si no hay categoría seleccionada
        $sql = "SELECT * FROM products";
        $stmt = $pdo->query($sql);
    }

    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al consultar los productos: " . $e->getMessage());
}

// Consultamos todas las categorías para mostrar en el filtro
try {
    $sql_categories = "SELECT * FROM categories";
    $stmt_categories = $pdo->query($sql_categories);
    $categories = $stmt_categories->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al consultar las categorías: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos - ProBikeXtreme</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css">
</head>

<body>
    <header class="bg-dark text-white text-center p-3">
        <h1>ProBikeXtreme</h1>
    </header>

    <div class="container mt-4">
        <div class="row">
            <!-- Menú dinámico de categorías -->
            <aside class="col-md-3">
                <h3 class="mb-3">Categorías</h3>
                <div class="accordion" id="categoriesAccordion">
                    <!-- Todos los productos -->
                    <div class="accordion-item">
                        <h2 class="accordion-header" id="headingAllProducts">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseAllProducts" aria-expanded="true" aria-controls="collapseAllProducts">
                                Todos los productos
                            </button>
                        </h2>
                        <div id="collapseAllProducts" class="accordion-collapse collapse show" aria-labelledby="headingAllProducts" data-bs-parent="#categoriesAccordion">
                            <div class="accordion-body">
                                <a href="productos.php" class="btn btn-outline-dark w-100">Ver todo</a>
                            </div>
                        </div>
                    </div>

                    <!-- Categorías principales y subcategorías -->
                    <?php foreach ($categories as $category): ?>
                        <?php if ($category['parent_id'] === null): ?>
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingCategory<?php echo $category['id']; ?>">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseCategory<?php echo $category['id']; ?>" aria-expanded="false"                                                                           aria-controls="collapseCategory<?php echo $category['id']; ?>">
                                        <?php echo htmlspecialchars($category['nombre']); ?>
                                    </button>
                                </h2>
                                <div id="collapseCategory<?php echo $category['id']; ?>" class="accordion-collapse collapse" aria-labelledby="headingCategory<?php echo $category['id']; ?>" data-bs-parent="#categoriesAccordion">
                                    <div class="accordion-body">
                                        <ul class="list-unstyled">
                                            <?php foreach ($categories as $subcategory): ?>
                                                <?php if ($subcategory['parent_id'] === $category['id']): ?>
                                                    <li>
                                                        <a href="productos.php?categoria=<?php echo $subcategory['id']; ?>" class="btn btn-outline-secondary w-100 mb-2">
                                                            <?php echo htmlspecialchars($subcategory['nombre']); ?>
                                                        </a>
                                                    </li>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </ul>
                                        <a href="productos.php?categoria=<?php echo $category['id']; ?>" class="btn btn-outline-dark w-100">Ver todo</a>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </aside>

            <!-- Listado de productos -->
            <section class="col-md-9">
                <h2>Productos</h2>
                <?php if (!empty($productos)): ?>
                    <div class="row">
                        <?php foreach ($productos as $producto): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card">
                                    <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" class="card-img-top" alt="Imagen de <?php echo htmlspecialchars($producto['nombre']); ?>">
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                                        <p class="card-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                                        <p class="card-text"><strong>€<?php echo number_format($producto['precio'], 2); ?></strong></p>
                                        <a href="detalle_producto.php?id=<?php echo $producto['idPrimaria']; ?>" class="btn btn-primary">Ver detalles</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No hay productos disponibles en esta categoría.</p>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <footer class="bg-dark text-white text-center p-3 mt-4">
        <p>&copy; 2025 ProBikeXtreme. Todos los derechos reservados.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
