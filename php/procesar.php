<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $latitud = $_POST['latitud'];
    $longitud = $_POST['longitud'];

    // Guardar coordenadas en un archivo de texto temporal
    $archivo = fopen("coordenadas.txt", "w");
    fwrite($archivo, "$latitud,$longitud");
    fclose($archivo);

    echo "✅ Coordenadas recibidas correctamente";
} else {
    echo "❌ No se recibieron datos.";
}
?>
