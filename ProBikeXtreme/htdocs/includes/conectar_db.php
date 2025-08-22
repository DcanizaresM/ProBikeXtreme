<?php
// Configuración de la base de datos
$host = "sql103.infinityfree.com"; // Cambia XXX por el número de tu servidor
$dbname = "if0_38067316_probikextreme"; // Nombre de tu base de datos
$user = "if0_38067316"; // Usuario proporcionado por InfinityFree
$password = "Zampa123"; // Contraseña de tu base de datos

try {
    // Creamos la conexión con PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    // Configuramos el manejo de errores
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Manejamos errores de conexión
    die("Error al conectar con la base de datos: " . $e->getMessage());
}
?>
