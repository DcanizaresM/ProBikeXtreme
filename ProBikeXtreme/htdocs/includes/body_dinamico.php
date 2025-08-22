<?php
// Verificamos si ya se incluyó la conexión a la base de datos
if (!isset($pdo)) {
    include __DIR__ . '/../includes/conectar_db.php';
}

// Configuramos la paginación
$productos_por_pagina = 4; // Número de productos por página
$pagina_actual = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina_actual - 1) * $productos_por_pagina;

// Contamos el total de productos
try {
    $sql_total = "SELECT COUNT(*) as total FROM products WHERE estado = 'activo'";
    $stmt_total = $pdo->query($sql_total);
    $total_productos = $stmt_total->fetch(PDO::FETCH_ASSOC)['total'];
} catch (PDOException $e) {
    die("Error al contar los productos: " . $e->getMessage());
}

// Calculamos el total de páginas
$total_paginas = ceil($total_productos / $productos_por_pagina);

// Consultamos los productos de la página actual
try {
    $sql_products = "SELECT * FROM products WHERE estado = 'activo' LIMIT :offset, :limit";
    $stmt_products = $pdo->prepare($sql_products);
    $stmt_products->bindValue(':offset', $offset, PDO::PARAM_INT);
    $stmt_products->bindValue(':limit', $productos_por_pagina, PDO::PARAM_INT);
    $stmt_products->execute();
    $productos = $stmt_products->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al consultar los productos: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProBikeXtreme - Cliente</title>
    <?php include __DIR__ . './enlaces_bootstrap.php'; ?>
</head>

<body>
    <!-- Sección principal de productos -->
    <section class="container mt-5">
        <h2>Bienvenido a ProBikeXtreme</h2>
        <p>Explora nuestra selección de productos para ciclistas.</p>

        <!-- Listado de productos -->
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
                                <form method="POST" action="/carrito/añadirCarrito.php">
                                    <input type="hidden" name="id" value="<?php echo $producto['id']; ?>">
                                    <button type="submit" name="añadir" class="btn btn-second-color">Añadir al carrito</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted">No hay productos disponibles en este momento.</p>
        <?php endif; ?>

        <!-- Paginación -->
        <nav aria-label="Paginación de productos">
            <ul class="pagination justify-content-center">
                <?php if ($pagina_actual > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagina=<?php echo $pagina_actual - 1; ?>" aria-label="Anterior">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $total_paginas; $i++): ?>
                    <li class="page-item <?php echo ($pagina_actual === $i) ? 'active' : ''; ?>">
                        <a class="page-link" href="?pagina=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php endfor; ?>

                <?php if ($pagina_actual < $total_paginas): ?>
                    <li class="page-item">
                        <a class="page-link" href="?pagina=<?php echo $pagina_actual + 1; ?>" aria-label="Siguiente">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </section>
</body>

</html>
