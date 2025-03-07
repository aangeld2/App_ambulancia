<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Preparar y ejecutar la consulta
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Usuario encontrado
        $user = $result->fetch_assoc();

        // Verificar la contraseña cifrada
        if (password_verify($password, $user['password'])) {
            // Autenticación exitosa, guardar sesión
            $_SESSION['username'] = $username;
            $_SESSION['user_type'] = $user['user_type']; // Asignar user_type
            $_SESSION['auxiliary_id'] = $user['id'];

            // Redirigir según el tipo de usuario
            switch ($user['user_type']) {
                case 1:
                    header("Location: informante_dashboard.php");
                    break;
                case 2:
                    header("Location: operario_dashboard.php");
                    break;
                case 3:
                    header("Location: logistico_dashboard.php");
                    break;
                case 4:
                    header("Location: radio_dashboard.php");
                    break;
                case 5:
                    header("Location: auxiliar_dashboard.php"); // Redirigir al auxiliar_dashboard.php
                    break;
                default:
                    $_SESSION['error'] = "Tipo de usuario no válido.";
                    header("Location: index.php");
            }
            exit();
        } else {
            // Contraseña incorrecta
            $_SESSION['error'] = "Contraseña incorrecta.";
            header("Location: index.php");
            exit();
        }
    } else {
        // Usuario no encontrado
        $_SESSION['error'] = "Usuario no encontrado.";
        header("Location: index.php");
        exit();
    }
}
?>
