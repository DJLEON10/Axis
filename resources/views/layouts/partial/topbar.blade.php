<nav class="main-header navbar navbar-expand navbar-dark navbar-custom completo" 
     style="background: linear-gradient(135deg, #1a2a4a 0%, #2d4a7a 100%); padding: 0.3rem 0.8rem;">
    
    {{-- Botón hamburguesa --}}
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button">
                <i class="fas fa-bars" style="color: white; font-size: 1.2rem;"></i>
            </a>
        </li>
    </ul>

    {{-- Título --}}
    <div style="color: white; margin-left: 8px; flex: 1; min-width: 0;">
        <a href="{{ route('home') }}" style="color: white; text-decoration: none;" title="Ir al Inicio">
            <h1 class="m-0" style="font-size: clamp(0.85rem, 3vw, 1.1rem); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                HBC Asistencia Humanitaria
            </h1>
        </a>
    </div>

    {{-- Usuario y logout --}}
    <ul class="navbar-nav ml-auto" style="flex-direction: row; align-items: center; gap: 8px;">
        
        {{-- Foto y nombre --}}
        <li class="nav-item d-flex align-items-center" style="gap: 6px;">
            @auth
                @php
                    $photo = Auth::user()->photo;
                    $userPhotoPath = $photo ? 'uploads/users/' . $photo : null;
                @endphp
                @if ($userPhotoPath && file_exists(public_path($userPhotoPath)))
                    <img class="img-circle elevation-2" 
                         src="{{ asset($userPhotoPath) }}" 
                         alt="{{ Auth::user()->name }}" 
                         style="width: 32px; height: 32px; object-fit: cover;">
                @else
                    <img src="{{ asset('backend/dist/img/avatar5.png') }}" 
                         class="img-circle elevation-2" 
                         style="width: 32px; height: 32px; object-fit: cover;" alt="">
                @endif
                {{-- Nombre solo visible en pantallas medianas+ --}}
                <span class="d-none d-md-inline" style="color: white; font-size: 0.9rem;">
                    {{ Auth::user()->name }}
                </span>
            @endauth
        </li>

        {{-- Botón logout --}}
        <li class="nav-item">
            <a class="nav-link" 
               href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
               title="Cerrar Sesión" 
               role="button"
               style="padding: 0.4rem 0.6rem;">
                <i class="fas fa-power-off" style="font-size: 1.3rem; color: #ff4444;"></i>
            </a>
            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none">
                @csrf
            </form>
        </li>
    </ul>
</nav>