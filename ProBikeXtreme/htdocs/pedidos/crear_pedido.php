<?php
// Iniciar sesión
session_start();

// Verificamos si el usuario está logueado
if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'cliente') {
    header("Location: ../auth/login.php?mensaje=Debes iniciar sesión para realizar un pedido.");
    exit();
}

// Incluimos conexión a la base de datos
include '../includes/conectar_db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario_id = $_SESSION['id'];

    // Verificamos si hay productos en el carrito
    if (empty($_SESSION['carrito'])) {
        header("Location: ../carrito/carrito.php?mensaje=El carrito está vacío.");
        exit();
    }

    try {
        // Iniciamos una transacción
        $pdo->beginTransaction();

        // Insertamos el pedido en la tabla `pedidos`
        $sql_pedido = "INSERT INTO pedidos (usuario_id, fecha_pedido, estado) VALUES (:usuario_id, NOW(), 'pendiente')";
        $stmt_pedido = $pdo->prepare($sql_pedido);
        $stmt_pedido->execute([':usuario_id' => $usuario_id]);
        $pedido_id = $pdo->lastInsertId();

        // Insertamos los detalles del pedido en la tabla `detalles_pedido`
        $sql_detalle = "INSERT INTO detalles_pedido (pedido_id, producto_id, cantidad, precio_unitario) VALUES (:pedido_id, :producto_id, :cantidad, :precio_unitario)";
        $stmt_detalle = $pdo->prepare($sql_detalle);

        foreach ($_SESSION['carrito'] as $id => $producto) {
            $stmt_detalle->execute([
                ':pedido_id' => $pedido_id,
                ':producto_id' => $id,
                ':cantidad' => $producto['cantidad'],
                ':precio_unitario' => $producto['precio']
            ]);
        }

        // Limpiamos el carrito
        $_SESSION['carrito'] = [];

        // Confirmamos la transacción
        $pdo->commit();

        header("Location: ../pedidos/ver_pedido.php?id=$pedido_id&mensaje=Pedido realizado con éxito.");
        exit();
    } catch (PDOException $e) {
        // Revertimos la transacción si hay un error
        $pdo->rollBack();
        die("Error al procesar el pedido: " . $e->getMessage());
    }
} else {
    header("Location: ../carrito/carrito.php");
    exit();
}
