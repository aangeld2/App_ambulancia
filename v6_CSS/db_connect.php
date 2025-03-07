<?php
$servername = "localhost";
$username = "root";
$password = "mysql";
$dbname = "ambulance_service";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
