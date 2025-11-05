<?php
// guardar.php — guarda las coordenadas que envía la ESP32

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['lat']) && isset($_POST['lng'])) {
        $lat = $_POST['lat'];
        $lng = $_POST['lng'];

        // Guardar coordenadas en formato JSON
        $data = json_encode(['lat' => $lat, 'lng' => $lng]);
        file_put_contents('coordenadas.txt', $data);

        echo "✅ Coordenadas guardadas correctamente";
    } else {
        echo "❌ Faltan datos (lat o lng)";
    }
} else {
    echo "Método inválido";
}
?>
