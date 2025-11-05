// Coordenadas iniciales por defecto (ej. centro de tu ciudad)
const CENTRO_INICIAL = [4.643594, -74.137868]; 
const ZOOM_INICIAL = 13;

// Inicializar el mapa
var map = L.map('map').setView(CENTRO_INICIAL, ZOOM_INICIAL);

// Agregar la capa de mapa de OpenStreetMap
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '© OpenStreetMap'
}).addTo(map);

// Crear un marcador y añadirlo al mapa
var marker = L.marker(CENTRO_INICIAL).addTo(map);

// Función para obtener las coordenadas y actualizar el mapa
function actualizarUbicacion() {
    // La URL debe apuntar a tu nuevo archivo PHP
    fetch('obtener_coordenadas.php')
        .then(response => response.json())
        .then(data => {
            const lat = parseFloat(data.lat);
            const lon = parseFloat(data.lon);
            
            if (lat !== 0 && lon !== 0) {
                const nuevaUbicacion = new L.LatLng(lat, lon);
                
                // Mueve el marcador a la nueva posición
                marker.setLatLng(nuevaUbicacion);
                
                // Opcional: Centrar el mapa en la nueva ubicación
                map.panTo(nuevaUbicacion);
            }
        })
        .catch(error => {
            console.error('Error al obtener coordenadas:', error);
        });
}

// Actualizar la ubicación cada 5 segundos (5000 ms)
setInterval(actualizarUbicacion, 5000); 

// Llamar a la función inmediatamente al cargar
actualizarUbicacion();