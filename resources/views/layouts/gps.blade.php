<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Laravel') }} - GPS</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }

        body {
            background: #f8f9fa;
        }

        .gps-container {
            width: 100%;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            flex-shrink: 0;
            padding: 0.8rem 1rem;
            z-index: 1000;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
            margin-bottom: 0;
        }

        .user-info {
            color: white;
            font-size: 0.9rem;
        }

        .gps-content {
            flex: 1;
            overflow: auto;
            -webkit-overflow-scrolling: touch;
            width: 100%;
            height: 100%;
            padding: 0;
            margin: 0;
        }

        #location-tracker-app,
        #live-map-app {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        #map {
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        /* Mobile specific */
        @media (max-width: 768px) {
            .navbar {
                padding: 0.6rem 0.8rem;
            }

            .navbar-brand {
                font-size: 1.2rem;
            }

            .user-info {
                font-size: 0.85rem;
            }
        }

        /* Leaflet overrides */
        .leaflet-control-container {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
    </style>

    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="gps-container">
        <!-- Navbar -->
        <nav class="navbar">
            <div style="display: flex; justify-content: space-between; align-items: center; width: 100%;">
                <div class="navbar-brand">{{ config('app.name', 'Laravel') }} - GPS</div>
                <span class="user-info">{{ Auth::user()->name ?? 'Guest' }}</span>
            </div>
        </nav>

        <!-- Content -->
        <div class="gps-content">
            @yield('content')
        </div>
    </div>

    <!-- Leaflet JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
</body>
</html>
