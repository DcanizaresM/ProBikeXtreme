<?php
// Incluimos el archivo de conexión a la base de datos
include 'conectar_db.php';

// Mensaje para el usuario
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);

    if (!empty($email)) {
        try {
            // Verificamos si el correo existe en la base de datos
            $sql = "SELECT * FROM users WHERE email = :email";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Lógica para generar un enlace de recuperación (simulado aquí)
                
                // Aquí me gustaría utilizar php mailer, pero aún no se si lo haré así o de otra forma
            } else {
                $message = "El correo ingresado no está registrado.";
            }
        } catch (PDOException $e) {
            $message = "Error al procesar la solicitud: " . $e->getMessage();
        }
    } else {
        $message = "Por favor, ingresa un correo válido.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recuperar Contraseña - ProBikeXtreme</title>
     <?php include __DIR__ . '/../includes/enlaces_bootstrap.php'; ?>
</head>

<body>
    <!-- Header -->
    <header class="p-3 bg-dark text-white text-center">
         <?php include __DIR__ . '/../includes/header.php'; ?>
    </header>

    <!-- Recuperar Contraseña -->
    <div class="container mt-5">
        <h2 class="text-center mb-4">Recuperar Contraseña</h2>

        <!-- Mostrar mensaje -->
        <?php if (!empty($message)): ?>
            <div class="alert <?php echo strpos($message, 'Hemos enviado') !== false ? 'alert-success' : 'alert-danger'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="recuperar_contrasena.php" method="post" class="bg-light p-4 rounded shadow">
            <div class="mb-3">
                <label for="email" class="form-label">Correo Electrónico:</label>
                <input type="email" id="email" name="email" class="form-control" placeholder="Ingresa tu correo" required>
            </div>
            <button type="submit" class="btn btn-dark w-100">Recuperar Contraseña</button>
        </form>

        <p class="text-center mt-3">
            ¿Recordaste tu contraseña? <a href="index.php" class="text-decoration-none">Inicia sesión</a>
        </p>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white text-center p-3 mt-5">
         <?php include __DIR__ . '/../includes/footer.php'; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>