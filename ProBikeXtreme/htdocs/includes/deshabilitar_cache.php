<?php
session_start();

// Deshabilitamos la caché
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Expires: Sat, 1 Jul 2000 05:00:00 GMT"); // Fecha en el pasado;

// Verificamos si el usuario está logueado
if (!isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    header('Location: ../index.php'); // Redirige al inicio de sesión si no está logueado
    exit();
}
?>
