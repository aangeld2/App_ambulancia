<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

// Obtener todos los incidentes
$incidents_sql = "SELECT id, caller_name FROM incident_reports";
$incidents_result = $conn->query($incidents_sql);

// Manejo de instrucciones
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['incident_id'])) {
    $incident_id = $_POST['incident_id'];
    $instructions = $_POST['instructions'];
    
    // Aquí puedes registrar las instrucciones en la base de datos
    // Ejemplo: registrar en una tabla llamada `radio_instructions`
    $sql = "INSERT INTO radio_instructions (incident_id, instructions, created_at) VALUES ('$incident_id', '$instructions', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "Instrucciones enviadas correctamente.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operador de Radio</title>
    <link rel="stylesheet" href="css/styles.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            color: #333;
        }

        h2 {
            text-align: center;
            margin-top: 20px;
            color: #0056b3;
        }

        form {
            display: flex;
            flex-direction: column;
            width: 80%;
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0px 0px 15px rgba(0, 0, 0, 0.1);
        }

        label {
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        select, textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            background-color: #d9534f;
            color: white;
            border: none;
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #c9302c;
        }

        h3 {
            text-align: center;
            margin-top: 20px;
            color: #333;
        }

        p {
            text-align: center;
            font-size: 14px;
            color: #555;
        }

        a {
            display: inline-block;
            text-align: center;
            margin: 20px auto;
            padding: 10px;
            background-color: red;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        a:hover {
            background-color: #c9302c;
        }

        .success-msg, .error-msg {
            text-align: center;
            margin: 20px auto;
            width: 80%;
            max-width: 500px;
            padding: 10px;
            border-radius: 5px;
        }

        .success-msg {
            background-color: #d4edda;
            color: #155724;
        }

        .error-msg {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <h2>Operador de Radio - Guía a la Ambulancia</h2>

    <form method="POST" action="">
        <label for="incident_id">Selecciona un Incidente:</label>
        <select name="incident_id" id="incident_id" required>
            <option value="">-- Seleccionar Incidente --</option>
            <?php while ($incident = $incidents_result->fetch_assoc()): ?>
                <option value="<?php echo $incident['id']; ?>"><?php echo htmlspecialchars($incident['caller_name']); ?></option>
            <?php endwhile; ?>
        </select>
        <button type="submit">Seleccionar Incidente</button>
    </form>

    <?php if (isset($_POST['incident_id'])): ?>
        <?php
        // Obtener el incidente seleccionado
        $incident_id = $_POST['incident_id'];
        $incident_sql = "SELECT * FROM incident_reports WHERE id='$incident_id'";
        $incident_result = $conn->query($incident_sql);

        if ($incident_result->num_rows > 0) {
            $incident = $incident_result->fetch_assoc();
        ?>
        <h3>Detalles del Incidente</h3>
        <p><strong>Nombre del Llamante:</strong> <?php echo htmlspecialchars($incident['caller_name']); ?></p>
        <p><strong>Descripción del Incidente:</strong> <?php echo htmlspecialchars($incident['incident_description']); ?></p>
        <p><strong>Hora del Incidente:</strong> <?php echo htmlspecialchars($incident['incident_time']); ?></p>
        <p><strong>Ubicación:</strong> Latitud: <?php echo htmlspecialchars($incident['latitude']); ?>, Longitud: <?php echo htmlspecialchars($incident['longitude']); ?></p>

        <h3>Instrucciones para la Ambulancia</h3>
        <form method="POST" action="">
            <input type="hidden" name="incident_id" value="<?php echo htmlspecialchars($incident['id']); ?>">
            <textarea name="instructions" rows="5" required placeholder="Escribe las instrucciones aquí..."></textarea><br><br>
            <button type="submit">Enviar Instrucciones</button>
        </form>
        <?php } else {
            echo "No se encontró el incidente con ID: $incident_id.";
        } ?>
    <?php endif; ?>

    <a href="logout.php">Cerrar Sesión</a>
</body>
</html>
