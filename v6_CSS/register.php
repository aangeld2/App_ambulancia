<?php
session_start();
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);  // Encriptar la contraseña
    $user_type = $_POST['user_type'];  // Capturar el tipo de usuario

    // Insertar nuevo usuario en la base de datos
    $sql = "INSERT INTO users (username, password, user_type) VALUES ('$username', '$password', '$user_type')";
    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <h2>Registro de Usuario</h2>
        <form action="" method="POST">
            <input type="text" name="username" placeholder="Nombre de usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            
            <!-- Selección de tipo de usuario -->
            <label for="user_type">Tipo de usuario:</label>
            <select name="user_type" id="user_type" required>
                <option value="1">Informante</option>
                <option value="2">Operario</option>
                <option value="3">Logístico</option>
            
                <option value="5">Auxiliar</option>
            </select>

            <button type="submit">Registrarse</button>
        </form>
        <p>¿Ya tienes una cuenta? <a href="index.php">Inicia sesión aquí</a></p>
    </div>
</body>
</html>
