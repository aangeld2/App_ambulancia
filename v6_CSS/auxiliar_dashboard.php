<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

// Habilitar errores para depuración
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Validar si el auxiliar ha iniciado sesión
if (!isset($_SESSION['auxiliary_id'])) {
    header('Location: login.php');
    exit();
}

$auxiliary_id = $_SESSION['auxiliary_id'];

// Obtener los incidentes asignados al auxiliar desde la tabla `assignments`
$incidents_sql = "SELECT id, caller_name FROM assignments WHERE auxiliary_id = ?";
$stmt = $conn->prepare($incidents_sql);
$stmt->bind_param("i", $auxiliary_id);
$stmt->execute();
$incidents_result = $stmt->get_result();

$incident_id = isset($_POST['incident_id']) ? (int)$_POST['incident_id'] : null;

// Obtener detalles del incidente seleccionado
$incident = null;
if ($incident_id) {
    $incident_sql = "SELECT * FROM assignments WHERE id = ? AND auxiliary_id = ?";
    $stmt = $conn->prepare($incident_sql);
    $stmt->bind_param("ii", $incident_id, $auxiliary_id);
    $stmt->execute();
    $incident_result = $stmt->get_result();

    if ($incident_result->num_rows > 0) {
        $incident = $incident_result->fetch_assoc();
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Auxiliar</title>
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
    <h2>Dashboard Auxiliar - Incidentes Asignados</h2>

    <form method="POST" action="auxiliar_dashboard.php">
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
        <p><strong>Nombre del Llamante:</strong> <?php echo htmlspecialchars($incident['caller_name']); ?></p>
        <p><strong>Descripción del Incidente:</strong> <?php echo htmlspecialchars($incident['incident_description']); ?></p>
        <p><strong>Hora del Incidente:</strong> <?php echo htmlspecialchars($incident['incident_time']); ?></p>
        <p><strong>Ubicación del Incidente:</strong> Latitud: <?php echo htmlspecialchars($incident['incident_lat']); ?>, Longitud: <?php echo htmlspecialchars($incident['incident_lng']); ?></p>
        <p><strong>Ubicación de la Ambulancia:</strong> Latitud: <?php echo htmlspecialchars($incident['ambulance_lat']); ?>, Longitud: <?php echo htmlspecialchars($incident['ambulance_lng']); ?></p>
        <p><strong>Nombre de la Ambulancia:</strong> <?php echo htmlspecialchars($incident['ambulance_name']); ?></p>

        <div id="map" style="height: 400px; width: 100%;"></div>

        <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
        <script src="https://unpkg.com/leaflet-routing-machine/dist/leaflet-routing-machine.js"></script>

        <script>
            const map = L.map('map').setView([<?php echo htmlspecialchars($incident['incident_lat']); ?>, <?php echo htmlspecialchars($incident['incident_lng']); ?>], 13);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19 }).addTo(map);

            const incidentLat = <?php echo htmlspecialchars($incident['incident_lat']); ?>;
            const incidentLng = <?php echo htmlspecialchars($incident['incident_lng']); ?>;
            let ambulanceLat = <?php echo htmlspecialchars($incident['ambulance_lat']); ?>;
            let ambulanceLng = <?php echo htmlspecialchars($incident['ambulance_lng']); ?>;

            // Inicializar el marcador de la ambulancia y el incidente
            let ambulanceMarker = L.marker([ambulanceLat, ambulanceLng]).addTo(map).bindPopup('Ambulancia Aquí').openPopup();
            L.marker([incidentLat, incidentLng]).addTo(map).bindPopup('Incidente: <?php echo htmlspecialchars($incident['incident_description']); ?>').openPopup();

            // Ruta inicial entre la ambulancia y el incidente
            let routingControl = L.Routing.control({
                waypoints: [L.latLng(ambulanceLat, ambulanceLng), L.latLng(incidentLat, incidentLng)],
                routeWhileDragging: true
            }).addTo(map);

            // Simular el movimiento de la ambulancia siguiendo los waypoints de la ruta
            routingControl.on('routesfound', function(e) {
                let route = e.routes[0];  // La primera ruta encontrada
                let waypoints = route.coordinates;  // Obtener todos los puntos de la ruta
                let step = 0;  // Comenzar desde el primer punto
                const delay = 1000;  // Milisegundos entre cada paso

                function moveAlongRoute() {
                    if (step < waypoints.length) {
                        let currentWaypoint = waypoints[step];

                        // Actualizar la posición del marcador de la ambulancia
                        if (ambulanceMarker) {
                            ambulanceMarker.setLatLng([currentWaypoint.lat, currentWaypoint.lng]);
                        }

                        step++;
                        setTimeout(moveAlongRoute, delay);  // Continuar moviendo al siguiente punto
                    } else {
                        ambulanceMarker.bindPopup('Ambulancia ha llegado al destino').openPopup();
                    }
                }

                // Empezar el movimiento simulado
                moveAlongRoute();
            });
        </script>
    <?php elseif ($incident_id): ?>
        <p>No se encontró el incidente con el ID proporcionado.</p>
    <?php endif; ?>

    <a href="logout.php" style="display: inline-block; margin-top: 20px; text-decoration: none; background-color: red; color: white; padding: 10px; border-radius: 5px;">Cerrar Sesión</a>
</body>
</html>
