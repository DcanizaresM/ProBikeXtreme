<?php
// Iniciar sesión
session_start();

// Incluimos el archivo de conexión a la base de datos
include __DIR__ . '/includes/conectar_db.php';

// Verificamos si el usuario ya está logueado y redirigirlo a su sección correspondiente
if (isset($_SESSION['role'])) {
    $currentPage = basename($_SERVER['SCRIPT_NAME']);
    switch ($_SESSION['role']) {
        case 'cliente':
            if ($currentPage !== 'index_cliente.php') {
                header('Location: cliente/index_cliente.php');
                exit();
            }
            break;
        case 'empleado':
            if ($currentPage !== 'index_empleado.php') {
                header('Location: empleado/index_empleado.php');
                exit();
            }
            break;
        case 'administrador':
            if ($currentPage !== 'index_administrador.php') {
                header('Location: administrador/index_administrador.php');
                exit();
            }
            break;
    }
}

// Inicio de sesión
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $password = $_POST['password'] ?? '';
    $error = '';

    try {
        // Buscamos el usuario en la base de datos
        $sql_user = "SELECT idPrimaria, role, password FROM users WHERE nombre = :nombre";
        $stmt_user = $pdo->prepare($sql_user);
        $stmt_user->execute([':nombre' => $nombre]);
        $user = $stmt_user->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            // Configuramos la sesión según el rol
            $_SESSION['id'] = $user['idPrimaria'];
            $_SESSION['role'] = $user['role'];

            switch ($user['role']) {
                case 'cliente':
                    header('Location: cliente/index_cliente.php');
                    break;
                case 'empleado':
                    header('Location: empleado/index_empleado.php');
                    break;
                case 'administrador':
                    header('Location: administrador/index_administrador.php');
                    break;
            }
            exit();
        } else {
            $error = 'Credenciales incorrectas.';
        }
    } catch (PDOException $e) {
        $error = 'Error al verificar las credenciales: ' . $e->getMessage();
    }
}

// Obtenemos los productos de la base de datos
try {
    $sql_products = "SELECT nombre, descripcion, precio, imagen FROM products LIMIT 10";
    $stmt_products = $pdo->query($sql_products);
    $products = $stmt_products->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error al obtener los productos: " . $e->getMessage());
}

// Incluimos la lógica del inicio de sesión
include __DIR__ . '/auth/login.php';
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
    <header>
        <?php include __DIR__ . '/includes/header.php'; ?>
    </header>
    <!-- Main content -->
    <div class="container-fluid">
        <div class="row" >
            <!-- Left section -->
            <aside class="col-md-2">
            <?php include __DIR__ . '/includes/leftAside_dinamico.php'; ?>
            </aside>

            <!-- Central section -->
                <section class="col-md-8">
                <?php include __DIR__ . '/includes/body_dinamico.php'; ?>
                </section>

            <!-- Right section -->
            <aside class="col-md-2 right-section form-container p-3 " >
                <h3 class="text-color black">Iniciar sesión</h3>

                <!-- Mostramos mensaje de error -->
                <?php if (!empty($message)): ?>
                    <div class="alert alert-danger"><?php echo htmlspecialchars($message); ?></div>
                <?php endif; ?>

                <form action="index.php" method="post" class="text-dark p-3 rounded">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Usuario:</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" placeholder="Introduce tu usuario" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña:</label>
                        <input type="password" id="password" name="password" class="form-control" placeholder="Introduce tu contraseña" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-second-color w-100">Iniciar sesión</button>
                    <p class="pt-3">
                        <a href="../auth/recuperar_contrasena.php" class="me-3">Olvidé mi contraseña</a>
                        <a href="../auth/register.php">Regístrate</a>
                    </p>
                </form>
            </aside>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3">
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>