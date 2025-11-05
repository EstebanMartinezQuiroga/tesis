<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $mensaje = $_POST['mensaje'];

    $destinatario = "seguraconambar@gmail.com";
    $asunto = "Nuevo mensaje del formulario Ámbar";
    $cuerpo = "Nombre: $nombre\nCorreo: $correo\nTeléfono: $telefono\n\nMensaje:\n$mensaje";

    if (mail($destinatario, $asunto, $cuerpo)) {
        header("Location: ../gracias.html");
        exit();
    } else {
        echo "⚠️ Error al enviar el correo.";
    }
}
?>
