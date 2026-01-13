<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Favoritos - Cinemas Aguilas Uas</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @vite(['resources/css/home.css', 'resources/css/ai-search.css'])
    
    {{-- Preparar URLs para el script JS (reutilizamos home.js) --}}
    @php $urls = $peliculas->pluck('video_url', 'id'); @endphp
    <script>
        window.homePlaybackLogRoute = "{{ route('playback.log') }}";
        window.peliculaUrls = JSON.parse('{!! addslashes(json_encode($urls)) !!}');
    </script>
    <script src="{{ asset('js/home.js') }}" defer></script>
    
    <style>
        .favorites-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 20px 4%;
            justify-content: flex-start;
        }
        .section-header {
            padding: 20px 4%;
            margin-top: 20px;
        }
    </style>
</head>

<body class="{{ session('dark_mode', true) ? 'dark-mode' : 'light-mode' }}">

    <header class="header">
        <div class="logo">Cinemas<span>AguilasUas</span></div>
        <nav>
            <ul class="menu">
                <li><a href="{{ route('home') }}">Inicio</a></li>
            </ul>
        </nav>
        
        <div class="user-options">
            <div class="profile-dropdown">
                <button class="profile-btn" id="profileMenuBtn">
                    @if($activeProfile)
                        <img src="{{ $activeProfile->avatar_url }}" alt="{{ $activeProfile->nombre_perfil }}" class="profile-avatar-small">
                        <span>{{ $activeProfile->nombre_perfil }}</span>
                        @if($activeProfile->es_niño)
                            <span class="kids-badge-small">NIÑOS</span>
                        @endif
                    @else
                        <span>{{ Auth::user()->name }}</span>
                    @endif
                    <svg class="arrow-icon" width="12" height="12" viewBox="0 0 12 12" fill="none"><path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                </button>
                
                <div class="profile-menu" id="profileMenu">
                    <a href="{{ route('profiles.index') }}" class="profile-menu-item">Cambiar de perfil</a>
                    <a href="{{ route('favoritos.index') }}" class="profile-menu-item">Favoritos</a>
                    <a href="{{ route('settings.index') }}" class="profile-menu-item">Ajustes</a>
                    <a href="{{ route('privacy.index') }}" class="profile-menu-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        Privacidad y Términos
                    </a>
                    <a href="{{ route('ayuda') }}" class="profile-menu-item">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2"/>
                            <path d="M12 16v-4m0-4h.01" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                        Ayuda
                    </a>
                    <div class="profile-menu-divider"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="profile-menu-item logout-item">Cerrar sesión</button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <main class="content">
        <div class="section-header">
            <h1 class="section-title">Mis Favoritos</h1>
        </div>

        <div class="favorites-grid">
            @forelse ($peliculas as $pelicula)
                <div class="movie-card" style="position: relative;">
                   <div style="position: relative;">
                     <!-- Botón de favorito (siempre activo aquí, permite quitarlo) -->
                     <button class="btn-favorite" 
                         onclick="toggleFavorite(event, '{{ $pelicula->id }}', this)" 
                          style="position: absolute; top: 10px; right: 10px; z-index: 10; background: rgba(0,0,0,0.5); border-radius: 50%; border: none; width: 35px; height: 35px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                           <i class="fa-heart fas" 
                                style="color: #ff4b5c; font-size: 1.2rem;">
                           </i>
                    </button>

                    <a href="#" onclick='openMovieTab(@json($pelicula))' style="display: block;">
                     <img src="{{ $pelicula->poster_url }}" alt="{{ $pelicula->title }}" style="width: 100%; border-radius: 8px;">
                   </a>
                   </div>

                    <div class="movie-info">
                      <h3>{{ $pelicula->title }}</h3>
                      <p style="font-size:0.9rem;">{{ $pelicula->genre }}</p>
                      <div class="movie-actions">
                       <a href="javascript:void(0)" class="btn-play" onclick="logView('{{ $pelicula->id }}', '{{ $pelicula->video_url }}')">▶ Reproducir</a>
                      </div>
                   </div>
                </div>
            @empty
                <div style="width: 100%; text-align: center; color: #aaa; padding: 50px;">
                    <i class="far fa-heart" style="font-size: 3rem; margin-bottom: 20px;"></i>
                    <p>Aún no has agregado películas a tus favoritos.</p>
                    <a href="{{ route('home') }}" style="color: #e50914; text-decoration: none; margin-top: 10px; display: inline-block;">Explorar catálogo</a>
                </div>
            @endforelse
        </div>
    </main>

    <footer>
        <p>© 2025 Cinemas Aguilas Uas | Universidad Autónoma de Sinaloa</p>
    </footer>

    {{-- Script para manejar favoritos (copiado de home.blade.php o referenciado si fuera un archivo común) --}}
    <script>
        function toggleFavorite(event, movieId, button) {
            event.preventDefault();
            event.stopPropagation();

            const icon = button.querySelector('i');
            // En esta vista, si está visible, es porque es favorito (fas). 
            // Si le damos clic, lo estamos quitando.
            const isRemoving = icon.classList.contains('fas'); 
            
            const url = `/favoritos/${movieId}`;
            const method = 'DELETE'; // En esta vista asumimos que la acción principal es borrar

            // Si por alguna razón el ícono estuviera vacío (re-agregando en la misma vista sin recargar)
            if (!isRemoving) {
                 // Lógica para volver a agregar si se implementa reactividad total sin recargar
                 // Pero por simplicidad, mantengamos el comportamiento de "quitar"
            }

            // Confirmación visual inmediata o esperar al servidor?
            // Esperemos al servidor para evitar inconsistencias.

            fetch(url, {
                method: isRemoving ? 'DELETE' : 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Error en el servidor');
                return response.json();
            })
            .then(data => {
                if (isRemoving) {
                    // Opcional: Remover la tarjeta del DOM
                    const card = button.closest('.movie-card');
                    if (card) {
                        card.style.opacity = '0';
                        setTimeout(() => card.remove(), 300); // Animación simple
                    }
                } else {
                    icon.classList.replace('far', 'fas');
                    icon.style.color = '#ff4b5c';
                }
                console.log(data.message);
            })
            .catch(error => {
                console.error('Error:', error);
                alert('No se pudo actualizar el favorito');
            });
        }
    </script>
</body>
</html>
