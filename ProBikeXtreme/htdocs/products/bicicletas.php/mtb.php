<?php
include __DIR__ . '/../../includes/conectar_db.php';
include __DIR__ . '/../../includes/header.php';

// Obtener productos MTB
try {
    $sql = "SELECT * FROM products WHERE tipo_producto = 'bicicleta' AND categoria_id = 1"; // Suponiendo que MTB tiene categoría 1
    $stmt = $pdo->query($sql);
    $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener los productos: " . $e->getMessage());
}
?>

<div class="container mt-5">
    <h1>Bicicletas MTB</h1>
    <div class="row">
        <?php foreach ($productos as $producto): ?>
            <div class="col-md-4 mb-4">
                <div class="card">
                    <img src="<?php echo htmlspecialchars($producto['imagen']); ?>" class="card-img-top" alt="Imagen del producto">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo htmlspecialchars($producto['nombre']); ?></h5>
                        <p class="card-text"><?php echo htmlspecialchars($producto['descripcion']); ?></p>
                        <p class="card-text">Precio: €<?php echo number_format($producto['precio'], 2); ?></p>
                        <a href="detalle_producto.php?id=<?php echo $producto['idPrimaria']; ?>" class="btn btn-primary">Ver Detalles</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php
include __DIR__ . '/../../includes/footer.php';
?>
