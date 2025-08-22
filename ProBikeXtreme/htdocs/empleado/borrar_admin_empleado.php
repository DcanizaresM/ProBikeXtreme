<?php
// Iniciar sesión
session_start();

// Verificamos si el usuario está autenticado como administrador
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrador') {
    header('Location: ../index.php');
    exit();
}

// Incluimos conexión a la base de datos
include __DIR__ . '/../includes/conectar_db.php';

// Verificamos si se proporcionó un ID de empleado válido
$id = $_GET['id'] ?? null;
$message = '';

if ($id) {
    try {
        // Cambiamos el estado del empleado a 'inactivo'
        $sql = "UPDATE users SET estado = 'inactivo' WHERE id = :id AND role = 'empleado'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':id' => $id]);

        if ($stmt->rowCount()) {
            $message = "Empleado desactivado correctamente.";
        } else {
            $message = "No se encontró el empleado o ya estaba inactivo.";
        }
    } catch (PDOException $e) {
        $message = "Error al desactivar el empleado: " . $e->getMessage();
    }
} else {
    $message = "ID de empleado no válido.";
}

// Redirigimos de nuevo a la página de gestión de empleado
header("Location: empleado_admin_general.php?message=" . urlencode($message));
exit();
