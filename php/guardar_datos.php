<?php
$servername = "localhost";
$username = "root"; // usuario por defecto de XAMPP
$password = ""; // normalmente sin contraseña
$dbname = "ambar_db"; // cambia por el nombre real de tu base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die("❌ Error de conexión: " . $conn->connect_error);
}

// Verificar si llegaron datos por POST
if (isset($_POST['latitud']) && isset($_POST['longitud'])) {
    $lat = $_POST['latitud'];
    $lon = $_POST['longitud'];

    // Insertar en la base de datos
    $sql = "INSERT INTO coordenadas (latitud, longitud, fecha) VALUES ('$lat', '$lon', NOW())";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Datos guardados correctamente";
    } else {
        echo "❌ Error al guardar: " . $conn->error;
    }
} else {
    echo "⚠️ No se recibieron datos";
}

$conn->close();
?>
