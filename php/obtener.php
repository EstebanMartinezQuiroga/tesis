<?php
if (file_exists("datos.txt")) {
    $data = file_get_contents("datos.txt");
    list($lat, $lon) = explode(",", $data);
    echo json_encode(["lat" => $lat, "lon" => $lon]);
} else {
    echo json_encode(["lat" => 0, "lon" => 0]);
}
?>
