<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mapa en Vivo - GPS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html, body { width: 100%; height: 100%; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 0.8rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
            z-index: 1000;
        }
        .navbar-brand { font-size: 1.3rem; font-weight: 700; }
        .user-info { font-size: 0.9rem; }
        .map-container {
            flex: 1;
            position: relative;
            overflow: hidden;
        }
        #map {
            width: 100%;
            height: 100%;
            z-index: 1;
        }
        .sidebar {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            max-width: 300px;
            max-height: 400px;
            overflow-y: auto;
            z-index: 999;
        }
        .sidebar-header {
            padding: 1rem;
            background: #10b981;
            color: white;
            font-weight: 700;
            border-radius: 12px 12px 0 0;
        }
        .sidebar-item {
            padding: 0.75rem 1rem;
            border-bottom: 1px solid #e5e7eb;
            cursor: pointer;
            transition: background 0.2s;
        }
        .sidebar-item:hover { background: #f3f4f6; }
        .sidebar-item:last-child { border-bottom: none; }
        .status-indicator {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            margin-right: 0.5rem;
            background: #10b981;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">🗺️ AXIS - Mapa en Vivo</div>
        <div class="user-info">{{ Auth::user()->name ?? 'Guest' }}</div>
    </div>

    <div class="map-container">
        <div id="map"></div>
        <div class="sidebar">
            <div class="sidebar-header">👥 Usuarios Activos</div>
            <div id="usersList"></div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
    <script>
        // Configuración del mapa
        const MAP_CENTER = [8.2371, -73.3562];
        const COLORS = ['#ff6b6b', '#4ecdc4', '#45b7d1', '#f9ca24', '#6c5ce7', '#a29bfe', '#fd79a8', '#fdcb6e'];
        let map;
        let markers = {};
        let pollingInterval;

        function initMap() {
            map = L.map('map').setView(MAP_CENTER, 14);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);
            console.log('✅ Mapa inicializado');
            loadLocations();
            startPolling();
        }

        function startPolling() {
            pollingInterval = setInterval(loadLocations, 5000);
        }

        function loadLocations() {
            fetch('/api/locations/active')
                .then(r => r.json())
                .then(data => {
                    if (data.success) {
                        updateMarkers(data.data);
                    }
                })
                .catch(err => console.error('Error loading locations:', err));
        }

        function updateMarkers(locations) {
            const currentTrackerKeys = new Set(locations.map(l => String(l.tracker_key ?? l.user_id ?? l.id)));
            
            // Remover marcadores que ya no están activos
            Object.keys(markers).forEach(trackerKey => {
                if (!currentTrackerKeys.has(String(trackerKey))) {
                    map.removeLayer(markers[trackerKey].marker);
                    if (markers[trackerKey].circle) map.removeLayer(markers[trackerKey].circle);
                    delete markers[trackerKey];
                }
            });

            // Actualizar o crear marcadores
            locations.forEach((location, index) => {
                const trackerKey = String(location.tracker_key ?? location.user_id ?? location.id);
                const color = COLORS[index % COLORS.length];
                const latlng = [location.latitude, location.longitude];

                if (!markers[trackerKey]) {
                    // Crear marcador
                    const marker = L.circleMarker(latlng, {
                        radius: 15,
                        fillColor: color,
                        color: 'white',
                        weight: 2,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map);

                    marker.bindPopup(`
                        <strong>${location.user_name || 'Usuario'}</strong><br>
                        📍 ${location.latitude.toFixed(6)}, ${location.longitude.toFixed(6)}<br>
                        📏 ±${Math.round(location.accuracy)} m<br>
                        🚗 ${location.speed} km/h<br>
                        📱 ${location.device_name || 'Unknown'}<br>
                        ⏰ ${new Date(location.created_at).toLocaleTimeString('es-ES')}
                    `);

                    // Crear círculo de precisión
                    const circle = L.circle(latlng, {
                        radius: location.accuracy,
                        fillColor: color,
                        color: color,
                        weight: 1,
                        opacity: 0.2,
                        fillOpacity: 0.1
                    }).addTo(map);

                    markers[trackerKey] = { marker, circle, color };
                } else {
                    // Actualizar posición
                    markers[trackerKey].marker.setLatLng(latlng);
                    markers[trackerKey].circle.setLatLng(latlng);
                    markers[trackerKey].circle.setRadius(location.accuracy);
                }
            });

            updateUsersList(locations);
        }

        function updateUsersList(locations) {
            const list = document.getElementById('usersList');
            list.innerHTML = locations.map((loc, i) => `
                <div class="sidebar-item" onclick="centerOnUser(${loc.latitude}, ${loc.longitude})">
                    <span class="status-indicator" style="background: ${COLORS[i % COLORS.length]};"></span>
                    <strong>${loc.user_name || 'Usuario'}</strong><br>
                    <small style="color: #6b7280;">
                        📍 ${loc.latitude.toFixed(4)}, ${loc.longitude.toFixed(4)}<br>
                        📱 ${loc.device_name || 'Unknown'}
                    </small>
                </div>
            `).join('');
        }

        function centerOnUser(lat, lng) {
            map.flyTo([lat, lng], 16);
        }

        window.addEventListener('load', initMap);
        console.log('📍 Script de mapa cargado');
    </script>
</body>
</html>
