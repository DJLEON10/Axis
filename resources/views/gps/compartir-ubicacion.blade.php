<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, user-scalable=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>AXIS - GPS</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html,
        body {
            width: 100%;
            height: 100%;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            background: #f8f9fa;
            display: flex;
            flex-direction: column;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            color: white;
            padding: 0.8rem 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-shrink: 0;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: white !important;
            margin-bottom: 0;
        }

        .user-info {
            font-size: 0.9rem;
            color: white;
        }

        .content {
            flex: 1;
            padding: 1rem;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
        }

        .status-box {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            color: white;
            font-weight: 600;
            text-align: center;
        }

        .status-inactive {
            background: #9ca3af;
        }

        .status-success {
            background: #10b981;
        }

        .status-warning {
            background: #f59e0b;
        }

        .status-danger {
            background: #ef4444;
        }

        .buttons {
            display: flex;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        button {
            flex: 1;
            padding: 1rem;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-start {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .btn-stop {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }

        button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        button:active:not(:disabled) {
            transform: scale(0.98);
        }

        .data-box {
            background: white;
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        .data-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem;
            border-bottom: 1px solid #e5e7eb;
        }

        .data-row:last-child {
            border-bottom: none;
        }

        .data-label {
            font-weight: 600;
            color: #333;
        }

        .data-value {
            font-family: monospace;
            color: #667eea;
            text-align: right;
        }

        .info-box {
            background: #dbeafe;
            color: #1e40af;
            padding: 1rem;
            border-radius: 10px;
            border-left: 4px solid #1e40af;
        }

        .info-list {
            list-style: none;
            padding-left: 0;
        }

        .info-list li {
            padding: 0.5rem 0;
        }

        .info-list li::before {
            content: "→ ";
            margin-right: 0.5rem;
        }

       .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 28px;
            background: linear-gradient(135deg, #0d6efd, #00c6ff);
            color: white;
            text-decoration: none;
            border-radius: 15px;
            font-size: 16px;
            font-weight: 600;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
            transition: all .3s ease;
        }

        .btn-home:hover {
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 10px 22px rgba(0, 0, 0, 0.35);
            color: white;
        }

        .btn-home i {
            font-size: 18px;
        }
  
    </style>
</head>

<body>
    <div class="navbar">
        <div class="navbar-brand">AXIS - GPS</div>
        <div style="display: flex; align-items: center; gap: 0.75rem;">
            <div class="user-info">{{ Auth::user()->name ?? 'Guest' }}</div>
            @auth
            <form id="logoutForm" method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="button" id="logoutButton" class="btn btn-sm btn-outline-light" onclick="logoutFromDevice(event)">Cerrar sesión</button>
            </form>
            @endauth
        </div>
    </div>

    <div class="content">
        <div id="status" class="status-box status-inactive">⭕ No compartiendo ubicación</div>

        <div class="buttons">
            <button id="startBtn" class="btn-start" onclick="startTracking()">🎯 Iniciar</button>
            <button id="stopBtn" class="btn-stop" onclick="stopTracking()" disabled>⏹ Detener</button>
            <a href="{{ route('home') }}?home=1" class="btn-home">
                    <i class="fas fa-home"></i> Ir al Panel
                </a>
        </div>

        <div id="dataContainer" style="display: none;">
            <div class="data-box">
                <div class="data-row">
                    <span class="data-label">📍 Latitud:</span>
                    <span class="data-value" id="latitude">-</span>
                </div>
                <div class="data-row">
                    <span class="data-label">📍 Longitud:</span>
                    <span class="data-value" id="longitude">-</span>
                </div>
                <div class="data-row">
                    <span class="data-label">📏 Precisión:</span>
                    <span class="data-value" id="accuracy">-</span>
                </div>
                <div class="data-row">
                    <span class="data-label">🚗 Velocidad:</span>
                    <span class="data-value" id="speed">-</span>
                </div>
                <div class="data-row">
                    <span class="data-label">🧭 Dirección:</span>
                    <span class="data-value" id="heading">-</span>
                </div>
                <div class="data-row">
                    <span class="data-label">📱 Dispositivo:</span>
                    <span class="data-value" id="device">-</span>
                </div>
                <div class="data-row">
                    <span class="data-label">🆔 ID del móvil:</span>
                    <span class="data-value" id="deviceToken" style="word-break: break-all;">-</span>
                </div>
                <div class="data-row" style="justify-content: flex-start;">
                    <button type="button" class="btn btn-sm btn-light" id="copyDeviceTokenBtn">Copiar ID</button>
                </div>
                <div class="data-row">
                    <span class="data-label">⏰ Última actualización:</span>
                    <span class="data-value" id="timestamp">-</span>
                </div>
                <div class="data-row">
                    <span class="data-label">✅ Actualizaciones:</span>
                    <span class="data-value" id="updateCount">0</span>
                </div>
               
            </div>
        </div>

        <div id="infoContainer">
            <div class="info-box">
                <strong>ℹ️ Cómo usar:</strong>
                <ul class="info-list">
                    <li>Haz clic en "🎯 Iniciar"</li>
                    <li>Permite el acceso a tu ubicación</li>
                    <li>Tu ubicación se compartirá en el mapa</li>
                </ul>
            </div>
        </div>

        <div id="errorContainer" style="display: none;">
            <div style="background: #fee2e2; color: #991b1b; padding: 1rem; border-radius: 10px; border-left: 4px solid #991b1b;">
                <strong>❌ Error:</strong><br>
                <span id="errorText" style="white-space: pre-line; display: block; margin-top: 0.5rem;"></span>
            </div>
        </div>

        <div id="debugContainer" style="background: #f3f4f6; padding: 1rem; border-radius: 10px; margin-top: 1rem; font-family: monospace; font-size: 0.85rem; max-height: 250px; overflow-y: auto; border: 2px solid #667eea;">
            <div style="font-weight: 700; margin-bottom: 0.5rem; color: #667eea;">🔧 DEBUG LOG (En vivo):</div>
            <div id="debugLog" style="line-height: 1.5; background: white; padding: 0.5rem; border-radius: 5px;"></div>
        </div>
    </div>

    <script>
        const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').content;
        let isTracking = false;
        let watchId = null;
        let updateCount = 0;
        let lastUpdateTime = 0;
        const UPDATE_INTERVAL = 10000;
        let debugLogs = [];
        const MAX_DEBUG_LOGS = 20;

        function getOrCreateDeviceToken() {
            const key = 'axis_gps_device_token';
            let token = null;

            try {
                token = localStorage.getItem(key);
            } catch (error) {
                token = null;
            }

            if (!token) {
                const randomPart = Math.random().toString(36).slice(2, 10);
                token = `dev_${Date.now()}_${randomPart}`;

                try {
                    localStorage.setItem(key, token);
                } catch (storageError) {
                    try {
                        sessionStorage.setItem(key, token);
                    } catch (sessionError) {
                        // Si no hay almacenamiento disponible, mantenemos el token en memoria.
                    }
                }
            }

            return token;
        }

        const DEVICE_TOKEN = getOrCreateDeviceToken();

        function addDebugLog(msg) {
            const timestamp = new Date().toLocaleTimeString('es-ES');
            debugLogs.unshift(`[${timestamp}] ${msg}`);
            if (debugLogs.length > MAX_DEBUG_LOGS) debugLogs.pop();
            document.getElementById('debugLog').innerHTML = debugLogs.map(log =>
                `<div>${log}</div>`
            ).join('');
        }

        function toggleDebug() {
            const debugContainer = document.getElementById('debugContainer');
            debugContainer.style.display = debugContainer.style.display === 'none' ? 'block' : 'none';
        }

        // Agregar botón para toggle debug
        document.addEventListener('DOMContentLoaded', () => {
            const statusEl = document.getElementById('status');
            statusEl.style.cursor = 'pointer';
            statusEl.addEventListener('click', toggleDebug);
            statusEl.title = 'Click para ocultar DEBUG';
            const deviceTokenEl = document.getElementById('deviceToken');
            if (deviceTokenEl) {
                deviceTokenEl.textContent = DEVICE_TOKEN;
            }
            const copyDeviceTokenBtn = document.getElementById('copyDeviceTokenBtn');
            if (copyDeviceTokenBtn) {
                copyDeviceTokenBtn.addEventListener('click', async () => {
                    try {
                        await navigator.clipboard.writeText(DEVICE_TOKEN);
                        addDebugLog('📋 ID del móvil copiado al portapapeles');
                    } catch (error) {
                        addDebugLog('⚠️ No se pudo copiar el ID del móvil');
                    }
                });
            }
            addDebugLog('✅ Página cargada correctamente');
            addDebugLog('📱 Dispositivo: ' + getDeviceType());
            addDebugLog('🌍 Geolocation: ' + (navigator.geolocation ? '✅ Disponible' : '❌ NO disponible'));
            addDebugLog('🔐 Contexto seguro: ' + (hasSecureOriginForGeolocation() ? '✅ Sí' : '❌ No'));
            addDebugLog('🆔 Token dispositivo: ' + DEVICE_TOKEN.slice(-8));

            if (isMobileDevice()) {
                statusEl.className = 'status-box status-warning';
                statusEl.textContent = '📱 ' + getDeviceType() + ' detectado. Buscando GPS...';
                addDebugLog('🚀 Auto-iniciando geolocalización en móvil');

                setTimeout(() => {
                    if (!isTracking) {
                        startTracking();
                    }
                }, 400);
            } else {
                statusEl.className = 'status-box status-inactive';
                statusEl.textContent = '🖥️ Abre este enlace desde el celular para compartir la ubicación.';
                document.getElementById('startBtn').style.display = 'none';
                addDebugLog('🖥️ Detección de escritorio: no se inicia geolocalización');
            }
        });

        function getDeviceType() {
            const ua = navigator.userAgent || '';
            if (/iPhone|iPad|iPod/i.test(ua)) return 'iPhone';
            if (/Android/i.test(ua)) return 'Android';
            if (isMobileDevice()) return 'Móvil';
            return 'Desktop';
        }

        function isMobileDevice() {
            const ua = navigator.userAgent || '';
            const hasMobileUserAgent = /Android|iPhone|iPad|iPod|Mobile/i.test(ua);
            const hasTouchSupport = (navigator.maxTouchPoints || 0) > 1;
            const isCoarsePointer = window.matchMedia ? window.matchMedia('(pointer: coarse)').matches : false;

            return hasMobileUserAgent || (hasTouchSupport && isCoarsePointer);
        }

        function isAllowedInsecureHost() {
            const host = window.location.hostname;
            return host === 'localhost' || host === '127.0.0.1' || host === '::1';
        }

        function hasSecureOriginForGeolocation() {
            return window.isSecureContext || isAllowedInsecureHost();
        }

        function buildSecureOriginMessage() {
            const currentUrl = window.location.href;
            const host = window.location.hostname;
            const origin = window.location.origin;

            return (
                '🔒 Geolocalización bloqueada por navegador\n\n' +
                'La ubicación solo funciona en HTTPS o localhost.\n\n' +
                'URL actual:\n' + currentUrl + '\n\n' +
                'Origen detectado:\n' + origin + '\n\n' +
                'Host actual detectado: ' + host
            );
        }

        function updateUI() {
            const statusEl = document.getElementById('status');
            const dataContainer = document.getElementById('dataContainer');

            if (!isTracking) {
                statusEl.className = 'status-box status-inactive';
                statusEl.textContent = '⭕ No compartiendo ubicación (click para DEBUG)';
                dataContainer.style.display = 'none';
                document.getElementById('startBtn').disabled = false;
                document.getElementById('stopBtn').disabled = true;
            } else {
                const accuracyText = document.getElementById('accuracy').textContent;
                const accuracy = parseFloat(accuracyText);

                if (isNaN(accuracy)) {
                    statusEl.className = 'status-box status-warning';
                    statusEl.textContent = '⏳ Aguardando datos GPS...';
                } else if (accuracy < 50) {
                    statusEl.className = 'status-box status-success';
                    statusEl.textContent = '✅ Ubicación Precisa ±' + Math.round(accuracy) + 'm';
                } else if (accuracy < 100) {
                    statusEl.className = 'status-box status-warning';
                    statusEl.textContent = '⚠️ Ubicación Normal ±' + Math.round(accuracy) + 'm';
                } else {
                    statusEl.className = 'status-box status-danger';
                    statusEl.textContent = '❌ Ubicación Imprecisa ±' + Math.round(accuracy) + 'm';
                }
                dataContainer.style.display = 'block';
                document.getElementById('startBtn').disabled = true;
                document.getElementById('stopBtn').disabled = false;
            }
        }

        function startTracking() {
            addDebugLog('🎯 Botón Iniciar presionado');
            console.log('🔍 Iniciando tracking...');
            document.getElementById('errorContainer').style.display = 'none';

            if (!isMobileDevice()) {
                showError('🖥️ Este enlace debe abrirse en un celular para compartir la ubicación.');
                isTracking = false;
                updateUI();
                return;
            }

            if (!navigator.geolocation) {
                addDebugLog('❌ Geolocation NO disponible');
                showError('Tu navegador no soporta geolocalización');
                return;
            }

            if (!hasSecureOriginForGeolocation()) {
                addDebugLog('⚠️ Origen inseguro detectado. Se intentará GPS igualmente.');
                addDebugLog('💡 Si falla, revisa el panel de error para solución rápida en Android.');
            }

            isTracking = true;
            document.getElementById('infoContainer').style.display = 'none';
            updateUI();

            const options = {
                enableHighAccuracy: true,
                timeout: 30000,
                maximumAge: 0
            };

            // Primero obtener posición actual
            addDebugLog('📍 Solicitando posición actual...');
            navigator.geolocation.getCurrentPosition(
                function(position) {
                    addDebugLog('✅ Posición ACTUAL recibida');
                    handlePositionSuccess(position);

                    // Luego iniciar watch para actualizaciones
                    addDebugLog('👀 Iniciando watchPosition para actualizaciones...');
                    try {
                        watchId = navigator.geolocation.watchPosition(
                            function(position) {
                                addDebugLog('✅ Actualización GPS recibida');
                                handlePositionSuccess(position);
                            },
                            function(error) {
                                addDebugLog('❌ Error en watch: ' + error.code);
                                if (isTracking) handlePositionError(error);
                            },
                            options
                        );
                        addDebugLog('✅ watchPosition iniciado ID: ' + watchId);
                    } catch (e) {
                        addDebugLog('💥 Error watch: ' + e.message);
                    }
                },
                function(error) {
                    addDebugLog('❌ Error getCurrentPosition: ' + error.code);
                    handlePositionError(error);
                    isTracking = false;
                    updateUI();
                },
                options
            );
        }

        function handlePositionSuccess(position) {
            addDebugLog('📨 Datos GPS recibidos');

            const coords = position.coords;
            const lat = coords.latitude.toFixed(8);
            const lon = coords.longitude.toFixed(8);
            const acc = Math.round(coords.accuracy);
            const spd = coords.speed ? Math.round(coords.speed * 3.6) : 0;
            const hdg = coords.heading ? Math.round(coords.heading) : 0;

            addDebugLog(`LAT: ${lat}, LON: ${lon}, ACC: ±${acc}m`);

            document.getElementById('latitude').textContent = lat;
            document.getElementById('longitude').textContent = lon;
            document.getElementById('accuracy').textContent = acc;
            document.getElementById('speed').textContent = spd + ' km/h';
            document.getElementById('heading').textContent = hdg + '°';
            document.getElementById('device').textContent = getDeviceType();
            document.getElementById('timestamp').textContent = new Date().toLocaleTimeString('es-ES');

            document.getElementById('errorContainer').style.display = 'none';

            updateUI();

            const now = Date.now();
            if (now - lastUpdateTime >= UPDATE_INTERVAL) {
                sendLocationToServer(lat, lon, acc, spd, hdg);
                lastUpdateTime = now;
            }
        }

        function handlePositionError(error) {
            addDebugLog('⚠️ Error código: ' + error.code + ' - ' + error.message);

            const secureOriginBlocked =
                error.code === 1 &&
                typeof error.message === 'string' &&
                error.message.toLowerCase().includes('secure origins');

            if (secureOriginBlocked) {
                showError(buildSecureOriginMessage());
                isTracking = false;
                updateUI();
                return;
            }

            const messages = {
                1: '🔒 PERMISO DENEGADO\n\n📱 iPhone:\n1. Abre Settings ⚙️\n2. Safari → Location Services\n3. Cambia esta app a "Always"\n4. Recarga esta página\n\n🤖 Android:\n1. Abre Settings\n2. Aplicaciones → Navegador\n3. Permisos → Ubicación\n4. Permite siempre',
                2: '📍 Ubicación no disponible\n\nIntenta:\n• Estar en un lugar abierto\n• Activar GPS en ajustes\n• Desactiva "Private Browsing"\n• Espera 30-60 segundos',
                3: '⏱️ Timeout (30 segundos)\n\nIntenta:\n• En WiFi (mejor que datos)\n• En lugar abierto\n• Vuelve a hacer clic'
            };

            const msg = messages[error.code] || 'Error: ' + error.code + '\n' + error.message;
            showError(msg);
            isTracking = false;
            updateUI();
        }

        function sendLocationToServer(lat, lon, acc, spd, hdg) {
            addDebugLog('📤 Enviando al servidor...');

            fetch('/api/locations/update', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        latitude: lat,
                        longitude: lon,
                        accuracy: acc,
                        speed: spd,
                        heading: hdg,
                        device_name: getDeviceType(),
                        device_token: DEVICE_TOKEN
                    })
                })
                .then(async response => {
                    const text = await response.text();
                    let payload = null;

                    try {
                        payload = text ? JSON.parse(text) : null;
                    } catch (parseError) {
                        payload = {
                            raw: text
                        };
                    }

                    if (!response.ok) {
                        const message = payload?.error || payload?.message || payload?.raw || 'Respuesta no válida';
                        throw new Error(`HTTP ${response.status}: ${message}`);
                    }

                    return payload;
                })
                .then(data => {
                    if (data.success) {
                        updateCount++;
                        document.getElementById('updateCount').textContent = updateCount;
                        if (data.data && data.data.device_name) {
                            addDebugLog('🛰️ Servidor registró: ' + data.data.device_name);
                        }
                        addDebugLog('✅ Enviada #' + updateCount);
                    } else {
                        addDebugLog('❌ ' + data.error);
                    }
                })
                .catch(err => {
                    addDebugLog('💥 Error red: ' + err.message);
                });
        }

        function stopTracking() {
            addDebugLog('⏹ Deteniendo...');

            if (watchId !== null) {
                navigator.geolocation.clearWatch(watchId);
                watchId = null;
            }

            isTracking = false;
            updateCount = 0;
            document.getElementById('updateCount').textContent = '0';
            document.getElementById('infoContainer').style.display = 'block';
            document.getElementById('errorContainer').style.display = 'none';
            updateUI();

            return fetch('/api/locations/stop', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN
                    },
                    body: JSON.stringify({
                        device_token: DEVICE_TOKEN
                    })
                })
                .then(r => r.json())
                .then(data => addDebugLog('✅ Detenido'))
                .catch(err => addDebugLog('❌ Error stop: ' + err.message));
        }

        function logoutFromDevice(event) {
            event.preventDefault();

            const logoutButton = document.getElementById('logoutButton');
            if (logoutButton) {
                logoutButton.disabled = true;
            }

            Promise.resolve(stopTracking())
                .catch(() => {})
                .finally(() => {
                    const logoutForm = document.getElementById('logoutForm');
                    if (logoutForm) {
                        logoutForm.submit();
                    }
                });
        }

        function showError(msg) {
            const errorTextEl = document.getElementById('errorText');
            errorTextEl.textContent = msg;
            errorTextEl.style.whiteSpace = 'pre-line';
            document.getElementById('errorContainer').style.display = 'block';
            addDebugLog('⚠️ Mostrando error al usuario');
        }

        addDebugLog('Script cargado ✓');
        updateUI();
    </script>
</body>

</html>