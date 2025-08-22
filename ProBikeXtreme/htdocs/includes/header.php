<meta http-equiv="Cache-Control" content="no-cache, mustrevalidate">
<header class="p-3 bg-dark">
    <div class="container d-flex justify-content-between align-items-center">
        <div class="d-flex">
            <a href="../index.php"><img src="../assets/imagenes/logo.png" alt="Imagen de ejemplo" class="img-fluid me-auto" style="max-width: 20%;"></a>
        </div>

        <nav>
            <ul class="nav">
                <li class="nav-item">
                    <a class="nav-link text-white" href="../index.php">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="../#about">Sobre nosotros</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="../#contact">Contacto</a>
                </li>
            </ul>
        </nav>

        <!-- Ícono del carrito con contador -->
<div id="cart-app" class="cart-container">
    <?php
    $total_productos = 0;

    if (isset($_SESSION['id']) && $_SESSION['role'] === 'cliente') {
        // Contamos productos en la base de datos
        include __DIR__ . '/../includes/conectar_db.php';
        $sql_carrito = "SELECT SUM(cantidad) as total FROM carrito WHERE usuario_id = :usuario_id";
        $stmt_carrito = $pdo->prepare($sql_carrito);
        $stmt_carrito->execute([':usuario_id' => $_SESSION['id']]);
        $total_productos = (int)$stmt_carrito->fetchColumn();
    } elseif (isset($_SESSION['carrito'])) {
        // Contamos productos en la sesión
        foreach ($_SESSION['carrito'] as $producto) {
            $total_productos += $producto['cantidad'];
        }
    }
    ?>
    <!-- Mostramos el total -->
    <a href="/carrito/carrito.php" class="cart-icon text-white">
        <i class="bi bi-cart"></i>
        <span class="badge btn-second-color "><?php echo $total_productos; ?></span> 
    </a>
</div>
    </div>
</header>
