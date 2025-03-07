<?php
session_start();
include 'db_connect.php';

$user_type = $_SESSION['user_type'];

switch ($user_type) {
    case 1:
        include 'informante_dashboard.php';
        break;
    case 2:
        include 'operario_dashboard.php';
        break;
    case 3:
        include 'logistico_dashboard.php';
        break;
    case 4:
        include 'radio_dashboard.php';
        break;
    case 5:
        include 'auxiliar_dashboard.php';
        break;
    default:
        echo "<p>Usuario no válido</p>";
}
?>
