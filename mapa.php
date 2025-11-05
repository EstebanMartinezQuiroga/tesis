<?php
// Archivo principal que muestra el mapa
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mapa de Coordenadas Ámbar</title>
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <style>
    body { margin: 0; font-family: Arial, sans-serif; }
    #map { height: 100vh; width: 100vw; }
    .leaflet-popup-content { font-size: 14px; }
  </style>
</head>
<body>

<div id="map"></div>

<script>
  // Crear mapa centrado en Bogotá
  const map = L.map('map').setView([4.643594, -74.137868], 13);

  // Cargar mapa base
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '© OpenStreetMap'
  }).addTo(map);

  // Función para obtener coordenadas desde PHP
  async function cargarPuntos() {
    try {
      const res = await fetch('php/obtener_datos.php'); // ruta corregida
      const datos = await res.json();

      // Borrar marcadores anteriores
      map.eachLayer(function (layer) {
        if (layer instanceof L.Marker) {
          map.removeLayer(layer);
        }
      });

      // Mostrar cada punto
      datos.forEach(punto => {
        const lat = parseFloat(punto.latitud);
        const lon = parseFloat(punto.longitud);
        const fecha = punto.fecha_hora || "Sin fecha";

        if (!isNaN(lat) && !isNaN(lon)) {
          L.marker([lat, lon]).addTo(map)
            .bindPopup(`<b>Lat:</b> ${lat}<br><b>Lon:</b> ${lon}<br><b>Fecha:</b> ${fecha}`);
        }
      });
    } catch (error) {
      console.error('Error cargando los datos:', error);
    }
  }

  cargarPuntos();               // Cargar al abrir
  setInterval(cargarPuntos, 10000); // Actualizar cada 10 segundos
</script>

</body>
</html>
