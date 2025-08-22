<?php
try {
    $sql = "SELECT * FROM categories";
    $stmt = $pdo->query($sql);
    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener las categorías: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ProBikeXtreme</title>
    <?php include __DIR__ . '/includes/enlaces_bootstrap.php'; ?>
</head>

<body>
    <!-- Left Section -->
    <aside class="col-12 left-section form-container p-5" style="height: 90vh; overflow-y: auto;">
    <h3 class="text-white">Categorías</h3>
    <ul class="nav flex-column">
        <?php
        //Categorías principales
        foreach ($categories as $category) {
            if ($category['parent_id'] === null) { 
                echo "<li class='nav-item'>";
                echo "<a class='nav-link text-black' data-bs-toggle='collapse' href='#collapse{$category['id']}' role='button' aria-expanded='false' aria-controls='collapse{$category['id']}'>";
                echo htmlspecialchars($category['nombre']);
                echo "</a>";

                // Subcategorías
                echo "<div class='collapse' id='collapse{$category['id']}'>";
                echo "<ul>";
                foreach ($categories as $subcategory) {
                    if ($subcategory['parent_id'] === $category['id']) {
                        echo "<li><a href='productos.php?categoria=" . htmlspecialchars($subcategory['id']) . "' class='text-black'>" . htmlspecialchars($subcategory['nombre']) . "</a></li>";
                    }
                }
                // Link para ver todo en la categoría principal
                echo "<li class='mt-2'><a href='productos.php?categoria=" . htmlspecialchars($category['id']) . "' class='text-secondary'><strong>Ver todo</strong></a></li>";
                echo "</ul>";
                echo "</div>";
                echo "</li>";
            }
        }
        ?>
    </ul>
    
</aside>

</body>

</html>
