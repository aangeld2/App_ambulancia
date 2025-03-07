<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $caller_name = $_POST['caller_name'];
    $incident_description = $_POST['incident_description'];
    $incident_time = date("Y-m-d H:i:s");
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    // Guardar la ubicación y otros datos del incidente en la base de datos
    $sql = "INSERT INTO incident_reports (caller_name, incident_description, incident_time, latitude, longitude)
            VALUES ('$caller_name', '$incident_description', '$incident_time', '$latitude', '$longitude')";

    if ($conn->query($sql) === TRUE) {
        echo "<p>El incidente ha sido registrado exitosamente.</p>";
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
    <title>Formulario de Registro de Incidentes</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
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

        #map {
            height: 300px;
            border: 1px solid #ccc;
            border-radius: 4px;
            margin-bottom: 15px;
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
    </style>
</head>
<body>
    <h2>Formulario de Registro de Incidentes</h2>
    <form method="POST" action="">
        <label for="caller_name">Nombre de quien llama:</label><br>
        <input type="text" name="caller_name" required><br>

        <label for="incident_description">Descripción del incidente:</label><br>
        <textarea name="incident_description" rows="5" required></textarea><br>

        <label for="incident_location">Selecciona la ubicación del incidente:</label><br>
        <div id="map"></div><br>

        <input type="hidden" id="latitude" name="latitude" required>
        <input type="hidden" id="longitude" name="longitude" required>

        <button type="button" id="share-location">Compartir mi ubicación</button><br><br>

        <button type="submit">Registrar Incidente</button>
    </form>

    

    <a href="logout.php">Cerrar Sesión</a>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <script>
        const map = L.map('map').setView([22.7709, -102.5832], 15); // Coordenadas de India por defecto (ajusta según sea necesario)

        // Capa de OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        let marker;

        // Inicializa el control de geocodificación
        const geocoder = L.Control.geocoder({
            defaultMarkGeocode: true
        }).on('markgeocode', function(e) {
            const latlng = e.geocode.center;
            // Actualiza la posición del marcador
            if (marker) {
                marker.setLatLng(latlng);
            } else {
                marker = L.marker(latlng).addTo(map);
            }

            // Actualiza los campos ocultos con las coordenadas seleccionadas
            document.getElementById("latitude").value = latlng.lat;
            document.getElementById("longitude").value = latlng.lng;

            // Centra el mapa en la ubicación seleccionada
            map.setView(latlng, 15);
        }).addTo(map);

        // Manejo del evento de clic en el mapa
        map.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;

            // Si ya hay un marcador, lo actualiza; si no, crea uno nuevo
            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng).addTo(map);
            }

            document.getElementById("latitude").value = lat;
            document.getElementById("longitude").value = lng;
        });

        document.getElementById("share-location").addEventListener("click", function() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(function(position){
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    if (marker) {
                        marker.setLatLng([lat, lng]);
                    } else {
                        marker = L.marker([lat, lng]).addTo(map);
                    }

                    map.setView([lat, lng], 15);

                    document.getElementById("latitude").value = lat;
                    document.getElementById("longitude").value = lng;
                }, function() {
                    alert("No se pudo obtener la ubicación");
                });
            } else {
                alert("La geolocalizacion no es compatible con tu navegador");
            }
        });
    </script>
</body>
</html>
