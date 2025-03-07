<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

// Verifica si el usuario está autenticado
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

// Obtener los incidentes desde la base de datos
$incident_sql = "SELECT * FROM incident_reports";
$incident_result = $conn->query($incident_sql);

// Obtener las ambulancias
$ambulance_sql = "SELECT * FROM ambulances";
$ambulance_result = $conn->query($ambulance_sql);

$ambulances = [];
if ($ambulance_result->num_rows > 0) {
    while ($ambulance_row = $ambulance_result->fetch_assoc()) {
        $ambulances[] = $ambulance_row; // Almacena todas las ambulancias en un array
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Operario de Localización de Recursos</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.css" />
    <style>
                * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f0f8ff;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }

        h2 {
            margin-bottom: 20px;
            color: #007bff;
        }

        form {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 400px; /* Ajusta el ancho según tus necesidades */
            text-align: left;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            outline: none;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.5);
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }



        a {
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            background-color: red;
            color: white;
            padding: 10px;
            border-radius: 5px;
        }

        a:hover {
            background-color: darkred;
        }
        #map {
            height: 400px;
            width: 100%;
            margin-bottom: 20px;
        }
        .ambulance-list {
            margin-bottom: 20px;
        }
        .ambulance-item {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            cursor: pointer;
            background-color: #f9f9f9;
        }
        .incident-item {
            border: 1px solid #ccc;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 5px;
            cursor: pointer;
            background-color: #e0f7fa;
        }
    </style>
</head>
<body>
    <h2>Operario de Localización de Recursos</h2>

    <h3>Incidentes Registrados</h3>
    <div id="incident-list">
        <?php
        if ($incident_result->num_rows > 0) {
            while ($incident_row = $incident_result->fetch_assoc()) {
                echo "<div class='incident-item' onclick='selectIncident({$incident_row['latitude']}, {$incident_row['longitude']}, \"{$incident_row['caller_name']}\", \"{$incident_row['incident_description']}\")'>";
                echo "<h4>Nombre del Llamante: " . $incident_row['caller_name'] . "</h4>";
                echo "<p>Descripción: " . $incident_row['incident_description'] . "</p>";
                echo "<p>Hora: " . $incident_row['incident_time'] . "</p>";
                echo "<p>Ubicación: (" . $incident_row['latitude'] . ", " . $incident_row['longitude'] . ")</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No hay incidentes registrados.</p>";
        }
        ?>
    </div>

    <h2>Ambulancias Disponibles</h2>
    <div class="ambulance-list" id="ambulance-list">
        <?php
        if (!empty($ambulances)) {
            foreach ($ambulances as $ambulance) {
                echo "<div class='ambulance-item' data-lat='{$ambulance['latitude']}' data-lng='{$ambulance['longitude']}' data-name='{$ambulance['ambulance_name']}' data-status='{$ambulance['status']}'>";
                echo "<h3>Nombre: {$ambulance['ambulance_name']}</h3>";
                echo "<p>Estado: {$ambulance['status']}</p>";
                echo "</div>";
            }
        } else {
            echo "<p>No hay ambulancias registradas.</p>";
        }
        ?>
    </div>

    <div id="map"></div>
    
    <div>
    <form id="logisticsForm" action="assign_incident.php" method="POST" style="display:none; border: 1px solid red; padding: 10px; background-color: #fff; display: inline-block;">
        <input type="hidden" id="incident_lat" name="incident_lat">
        <input type="hidden" id="incident_lng" name="incident_lng">
        <input type="hidden" id="incident_caller_name" name="incident_caller_name">
        <input type="hidden" id="incident_description" name="incident_description">
        <input type="hidden" id="incident_time" name="incident_time">

        <input type="hidden" id="ambulance_lat" name="ambulance_lat">
        <input type="hidden" id="ambulance_lng" name="ambulance_lng">
        <input type="hidden" id="ambulance_name" name="ambulance_name">
        <input type="hidden" id="ambulance_id" name="ambulance_id">
        <input type="hidden" id="auxiliary_id" name="auxiliary_id">



        <button type="submit">Enviar al Operador Logístico</button>
    </form>

    <a href="logout.php" style="display: inline-block; margin-top: 20px; text-decoration: none; background-color: red; color: white; padding: 10px; border-radius: 5px; margin-left: 10px;">Cerrar Sesión</a>
</div>


    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>
    <script>
        const map = L.map('map').setView([22.7709, -102.5832], 15); // Ajusta las coordenadas según tu ubicación

        // Capa de OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        function addAmbulancesToMap(ambulances) {
            ambulances.forEach(ambulance => {
                const lat = parseFloat(ambulance.latitude);
                const lng = parseFloat(ambulance.longitude);
                const name = ambulance.ambulance_name;

                // Crear un marcador para cada ambulancia
                L.marker([lat, lng])
                    .bindPopup(`<b>Ambulancia:</b> ${name}`)
                    .addTo(map);
            });
        }

        let routeControl = null; // Variable para guardar el control de la ruta
        let incidentLat, incidentLng, incidentSelected = false;

        // Función para seleccionar un incidente y buscar la ambulancia más cercana
        async function selectIncident(lat, lng, callerName, description) {
            incidentSelected = true; 
            incidentLat = lat;
            incidentLng = lng;
            
            // Mover el mapa al incidente
            map.setView([lat, lng], 15);

            // Agregar un marcador en el incidente
            let incidentMarker = L.marker([lat, lng]).addTo(map);

            // Actualizar el formulario con los detalles del incidente
            document.getElementById('incident_lat').value = lat;
            document.getElementById('incident_lng').value = lng;
            document.getElementById('incident_caller_name').value = callerName;
            document.getElementById('incident_description').value = description;
            const incidentTime = new Date();
            const formattedIncidentTime = incidentTime.toISOString().slice(0, 19).replace('T', ' ');
            document.getElementById('incident_time').value = formattedIncidentTime;

            const ambulances = <?php echo json_encode($ambulances); ?>;
            let closestAmbulance = null;
            let shortestDistance = Infinity;

            // Recorrer todas las ambulancias y calcular la distancia con carreteras usando leaflet-routing-machine
            for (const ambulance of ambulances) {
                let distance = await calculateDistanceWithRoads([ambulance.latitude, ambulance.longitude], [lat, lng]);
                
                if (distance < shortestDistance && ambulance.status === 'available') {
                    closestAmbulance = ambulance;
                    shortestDistance = distance;
                }
            }

            if (closestAmbulance) {
                alert(`Ambulancia más cercana seleccionada: ${closestAmbulance.ambulance_name}`);
                selectAmbulance(closestAmbulance);
            } else {
                alert("No hay ambulancias disponibles.");
            }
        }

        // Función para calcular la distancia entre dos puntos usando carreteras
        function calculateDistanceWithRoads(start, end) {
            return new Promise((resolve, reject) => {
                const router = L.Routing.osrmv1({serviceUrl: 'https://router.project-osrm.org/route/v1'});
                router.route([
                    L.Routing.waypoint(L.latLng(start[0], start[1])),
                    L.Routing.waypoint(L.latLng(end[0], end[1]))
                ], (err, routes) => {
                    if (err) {
                        console.error(err);
                        reject(err);
                    } else {
                        const distance = routes[0].summary.totalDistance; // en metros
                        resolve(distance / 1000); // convierte a kilómetros
                    }
                });
            });
        }

        // Función para seleccionar una ambulancia
        function selectAmbulance(ambulance) {
            const lat = ambulance.latitude;
            const lng = ambulance.longitude;
            const name = ambulance.ambulance_name;
            const id = ambulance.id;
            const aux = ambulance.auxiliary_id;

            // Actualizar el formulario con los detalles de la ambulancia
            document.getElementById('ambulance_lat').value = lat;
            document.getElementById('ambulance_lng').value = lng;
            document.getElementById('ambulance_name').value = name;
            document.getElementById('ambulance_id').value = id;
            document.getElementById('auxiliary_id').value = aux;



            // Mostrar el formulario
            document.getElementById('logisticsForm').style.display = 'block';

            // Si hay una ruta previa, eliminarla
            if (routeControl) {
                map.removeControl(routeControl);
            }

            // Crear la ruta desde la ambulancia al incidente
            routeControl = L.Routing.control({
                waypoints: [
                    L.latLng(lat, lng),
                    L.latLng(incidentLat, incidentLng)
                ],
                routeWhileDragging: true
            }).addTo(map);
        }

        // Añadir ambulancias al mapa
        addAmbulancesToMap(<?php echo json_encode($ambulances); ?>);
    </script>
</body>
</html>
