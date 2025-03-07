<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

$incident_id = null;
if (isset($_POST['incident_id']) && !empty($_POST['incident_id'])) {
    $incident_id = (int)$_POST['incident_id'];  // Convertir a número entero para mayor seguridad
} elseif (isset($_GET['id']) && !empty($_GET['id'])) {
    $incident_id = (int)$_GET['id'];  // Convertir a número entero
}

$incidents_sql = "SELECT id, caller_name FROM assignments";
$incidents_result = $conn->query($incidents_sql);

$incident = null;
if ($incident_id) {
    $incident_sql = "SELECT * FROM assignments WHERE id=?";
    $stmt = $conn->prepare($incident_sql);
    $stmt->bind_param("i", $incident_id);
    $stmt->execute();
    $incident_result = $stmt->get_result();
    
    if ($incident_result->num_rows > 0) {
        $incident = $incident_result->fetch_assoc();
    }
    $stmt->close();
}

$auxiliary = null;
if (isset($incident['auxiliary_id'])) {
    $auxiliary_sql = "SELECT id, username FROM users WHERE id=?";
    $stmt = $conn->prepare($auxiliary_sql);
    $stmt->bind_param("i", $incident['auxiliary_id']);
    $stmt->execute();
    $auxiliary_result = $stmt->get_result();

    if ($auxiliary_result->num_rows > 0) {
        $auxiliary = $auxiliary_result->fetch_assoc();
    }
    $stmt->close();
}

// Manejar el envío de información al auxiliar
$success_message = null;
if (isset($_POST['action']) && $_POST['action'] == 'send_to_auxiliary') {
    // Simular el envío de la información al auxiliar
    $success_message = "La información ha sido enviada al auxiliar exitosamente.";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operador Logístico</title>
    
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            color: #333;
            line-height: 1.6;
            padding: 20px;
        }

        h2, h3 {
            color: #007bff;
        }

        h2 {
            margin-bottom: 20px;
        }

        form {
            background-color: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background-color: #007bff;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        p {
            margin: 10px 0;
        }

        .checkbox-container {
            margin-bottom: 20px;
        }

        .checkbox-container input[type="checkbox"] {
            margin-right: 10px;
        }

        .success-message {
            color: green;
            margin-bottom: 20px;
        }

        .logout-link {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background-color: red;
            color: white;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>

<body>
    <h2>Operador Logístico - Selección de Incidente</h2>

    <form method="POST" action="">
        <label for="incident_id">Selecciona un Incidente:</label>
        <select name="incident_id" id="incident_id" required>
            <option value="">-- Seleccionar Incidente --</option>
            <?php while ($row = $incidents_result->fetch_assoc()): ?>
                <option value="<?php echo $row['id']; ?>" <?php if ($incident_id == $row['id']) echo 'selected'; ?>>
                    <?php echo htmlspecialchars($row['caller_name']); ?>
                </option>
            <?php endwhile; ?>
        </select>
        <button type="submit">Ver Detalles</button>
    </form>

    <?php if ($incident): ?>
    <h3>Detalles del Incidente</h3>
    <form method="POST" action="">
        <input type="hidden" name="incident_id" value="<?php echo htmlspecialchars($incident['id']); ?>">
        <input type="hidden" name="caller_name" value="<?php echo htmlspecialchars($incident['caller_name']); ?>">
        <input type="hidden" name="incident_description" value="<?php echo htmlspecialchars($incident['incident_description']); ?>">
        <input type="hidden" name="latitude" value="<?php echo htmlspecialchars($incident['incident_lat']); ?>">
        <input type="hidden" name="longitude" value="<?php echo htmlspecialchars($incident['incident_lng']); ?>">
        <input type="hidden" name="auxiliary_id" value="<?php echo htmlspecialchars($auxiliary['id']); ?>">
        <input type="hidden" name="auxiliary_username" value="<?php echo htmlspecialchars($auxiliary['username']); ?>">

        <p><strong>Nombre del Llamante:</strong> <?php echo htmlspecialchars($incident['caller_name']); ?></p>
        <p><strong>Descripción del Incidente:</strong> <?php echo htmlspecialchars($incident['incident_description']); ?></p>
        <p><strong>Hora del Incidente:</strong> <?php echo htmlspecialchars($incident['incident_time']); ?></p>
        <p><strong>Ubicación del Incidente:</strong> Latitud: <?php echo htmlspecialchars($incident['incident_lat']); ?>, Longitud: <?php echo htmlspecialchars($incident['incident_lng']); ?></p>
        <p><strong>Ubicación de la Ambulancia:</strong> Latitud: <?php echo htmlspecialchars($incident['ambulance_lat']); ?>, Longitud: <?php echo htmlspecialchars($incident['ambulance_lng']); ?></p>
        <p><strong>Nombre de la Ambulancia:</strong> <?php echo htmlspecialchars($incident['ambulance_name']); ?></p>

        <?php if (isset($auxiliary)): ?>
            <p><strong>Auxiliar Asociado:</strong> <?php echo htmlspecialchars($auxiliary['username']); ?></p>
            <button type="submit" name="action" value="send_to_auxiliary">Enviar Información al Auxiliar</button>
        <?php else: ?>
            <p>No hay un auxiliar asociado para este incidente.</p>
        <?php endif; ?>
    </form>

    <!-- Mostrar mensaje de éxito -->
    <?php if ($success_message): ?>
        <p class="success-message"><?php echo $success_message; ?></p>
    <?php endif; ?>

    <?php elseif ($incident_id): ?>
        <p>No se encontró el incidente con el ID proporcionado.</p>
    <?php endif; ?>

    <a href="logout.php" class="logout-link">Cerrar Sesión</a>
    
    <div id="map" style="height: 400px; width: 100%;"></div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

    <script>
    const map = L.map('map').setView([<?php echo htmlspecialchars($incident['incident_lat']); ?>, <?php echo htmlspecialchars($incident['incident_lng']); ?>], 13);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
    }).addTo(map);

    const incidentLat = <?php echo htmlspecialchars($incident['incident_lat']); ?>;
    const incidentLng = <?php echo htmlspecialchars($incident['incident_lng']); ?>;
    const ambulanceLat = <?php echo htmlspecialchars($incident['ambulance_lat']); ?>;
    const ambulanceLng = <?php echo htmlspecialchars($incident['ambulance_lng']); ?>;
    
    L.marker([incidentLat, incidentLng]).addTo(map)
        .bindPopup('Incidente: <?php echo htmlspecialchars($incident['incident_description']); ?>')
        .openPopup();
    
    L.marker([ambulanceLat, ambulanceLng]).addTo(map)
        .bindPopup('Ambulancia Aquí')
        .openPopup();

    L.Routing.control({
        waypoints: [
            L.latLng(ambulanceLat, ambulanceLng),
            L.latLng(incidentLat, incidentLng)
        ],
        routeWhileDragging: true
    }).addTo(map);
    </script>
    
</body>
</html>
