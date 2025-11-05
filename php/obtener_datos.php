<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ambar_db";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

$sql = "SELECT latitud, longitud FROM coordenadas ORDER BY id DESC";
$result = $conn->query($sql);

$datos = array();

while ($row = $result->fetch_assoc()) {
    $datos[] = $row;
}

echo json_encode($datos, JSON_UNESCAPED_UNICODE);

$conn->close();
?>
