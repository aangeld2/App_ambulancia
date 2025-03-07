<?php
$servername = "localhost";
$username = "root"; // Cambia esto si usas otro usuario
$password = "mysql"; // Cambia esto si usas otra contraseña
$dbname = "ambulance_service"; // Nombre de la base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
