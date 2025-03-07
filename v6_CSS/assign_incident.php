<?php
session_start();
include 'db_connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $ambulanceName = $_POST['ambulance_name'];
    $incidentLat = $_POST['incident_lat'];
    $incidentLng = $_POST['incident_lng'];
    $incidentDescription = $_POST['incident_description'];
    $incidentCallerName = $_POST['incident_caller_name'];
    $incidentTime = $_POST['incident_time'];
    $ambulanceLat = $_POST['ambulance_lat'];
    $ambulanceLng = $_POST['ambulance_lng'];
    $ambulanceId = $_POST['ambulance_id'];
    $auxiliaryId = $_POST['auxiliary_id'];



    // Aquí puedes hacer las consultas necesarias para asignar la ambulancia
    // Por ejemplo, actualizar el estado de la ambulancia y el incidente en la base de datos

    // Suponiendo que haya una tabla 'assignments' para llevar el registro de asignaciones
    $sql = "INSERT INTO assignments (ambulance_name, incident_lat, incident_lng, incident_description, caller_name, ambulance_lat, ambulance_lng, incident_time, ambulance_id, auxiliary_id) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssii", $ambulanceName, $incidentLat, $incidentLng, $incidentDescription, $incidentCallerName, $ambulanceLat, $ambulanceLng, $incidentTime, $ambulanceId, $auxiliaryId);

    if ($stmt->execute()) {
        echo "Asignación enviada correctamente al operario logístico.";
    } else {
        echo "Error al enviar la asignación: " . $conn->error;
    }

    // Aquí puedes redirigir al usuario de vuelta a la página principal o mostrar un mensaje
}
?>
