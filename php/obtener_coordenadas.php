<?php
// Configuración de la Base de Datos
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "geolocalizacion";
$tableName = "coordenadas";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    // Si falla la conexión, devuelve un JSON con coordenadas por defecto.
    header('Content-Type: application/json');
    echo json_encode(["lat" => 0, "lon" => 0]);
    exit();
}

// Selecciona la última coordenada guardada (asumiendo ID autoincremental)
$sql = "SELECT latitud, longitud FROM $tableName ORDER BY id DESC LIMIT 1";
$result = $conn->query($sql);

header('Content-Type: application/json');

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    // Devuelve los datos en formato JSON que espera JavaScript
    echo json_encode(["lat" => $row["latitud"], "lon" => $row["longitud"]]);
} else {
    // Si la tabla está vacía
    echo json_encode(["lat" => 0, "lon" => 0]);
}

$conn->close();
?>