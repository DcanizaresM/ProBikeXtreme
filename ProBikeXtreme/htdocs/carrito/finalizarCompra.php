<?php
// Iniciar sesión
session_start();

// Incluir conexión a la base de datos
include __DIR__ . '/../includes/conectar_db.php';

// Verificar si el usuario está autenticado
if (!isset($_SESSION['role'])) {
    header("Location: /auth/register.php?mensaje=Debes registrarte para finalizar la compra.");
    exit();
}

// Verificar el rol del usuario
if ($_SESSION['role'] !== 'cliente') {
    header("Location: /auth/register.php?mensaje=Debes registrarte para finalizar la compra.");
    exit();
}

// Calcular el total de la compra desde la base de datos
try {
    $usuario_id = $_SESSION['id'];
    $sql = "SELECT SUM(c.cantidad * p.precio) AS total
            FROM carrito c
            INNER JOIN products p ON c.producto_id = p.id
            WHERE c.usuario_id = :usuario_id";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([':usuario_id' => $usuario_id]);
    $totalCompra = $stmt->fetchColumn();

    if (!$totalCompra) {
        echo "El carrito está vacío.";
        exit();
    }
} catch (PDOException $e) {
    die("Error al calcular el total: " . $e->getMessage());
}

// Integración con PayPal
$urlPayPal = "https://www.sandbox.paypal.com/cgi-bin/webscr"; // Cambiar a producción si es necesario
$businessEmail = "tu-email-business@paypal.com";
$returnUrl = "https://tusitio.com/pedidos/exito.php";
$cancelUrl = "https://tusitio.com/pedidos/cancelado.php";
$currencyCode = "EUR";

// Generar formulario para redirigir a PayPal
echo "<form id='paypalForm' action='$urlPayPal' method='post'>
    <input type='hidden' name='cmd' value='_xclick'>
    <input type='hidden' name='business' value='$businessEmail'>
    <input type='hidden' name='item_name' value='Compra en ProBikeXtreme'>
    <input type='hidden' name='amount' value='$totalCompra'>
    <input type='hidden' name='currency_code' value='$currencyCode'>
    <input type='hidden' name='return' value='$returnUrl'>
    <input type='hidden' name='cancel_return' value='$cancelUrl'>
</form>";

// Redirigir automáticamente al formulario
echo "<script>document.getElementById('paypalForm').submit();</script>";
?>
