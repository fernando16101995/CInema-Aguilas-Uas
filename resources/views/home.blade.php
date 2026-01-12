<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinemas Aguilas Uas - Home</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    @vite(['resources/css/home.css', 'resources/css/ai-search.css'])
    @php $urls = $peliculas->pluck('video_url', 'id'); @endphp
    <script>
        window.homePlaybackLogRoute = "{{ route('playback.log') }}";
        window.peliculaUrls = JSON.parse('{!! addslashes(json_encode($urls)) !!}');        
        // Función para abrir detalles de película
        function openMovieTab(pelicula) {
            console.log('openMovieTab llamada con:', pelicula);
            try {
                const win = window.open('', '_blank');
                if (!win) {
                    alert('Por favor, permite las ventanas emergentes para ver los detalles de la película');
                    return false;
                }
                win.document.write(`
                    <html lang="es">
                    <head>
                        <title>${pelicula.title}</title>
                        <meta charset="UTF-8">
                        <meta name="viewport" content="width=device-width, initial-scale=1.0">
                        <style>
                            body { font-family: 'Poppins', sans-serif; background: #001F3F; color: #fff; margin: 0; padding: 0; }
                            .container { max-width: 600px; margin: 40px auto; background: #012040; border-radius: 12px; box-shadow: 0 8px 32px rgba(0,0,0,0.3); padding: 2rem; }
                            img { width: 100%; border-radius: 8px; margin-bottom: 1.5rem; }
                            h1 { color: #FFD700; margin-bottom: 1rem; }
                            .meta { color: #FFD700; margin-bottom: 1rem; }
                            .desc { margin-bottom: 2rem; line-height: 1.6; }
                            .btn-play { background: #FFD700; color: #001F3F; padding: 0.7rem 1.5rem; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 1.1rem; display: inline-block; }
                            .btn-play:hover { background: #fff; color: #001F3F; }
                            .btn-back { background: #4b5563; color: #fff; padding: 0.7rem 1.5rem; border-radius: 8px; font-weight: bold; text-decoration: none; font-size: 1.1rem; display: inline-block; margin-top: 1.5rem; border: none; cursor: pointer; }
                            .btn-back:hover { background: #FFD700; color: #001F3F; }
                        </style>
                        <script>
                            function clickReproducir() {
                                if (window.opener && window.opener.logView) {
                                    window.opener.logView(${pelicula.id}, "${pelicula.video_url}"); 
                                }
                                if ('${pelicula.video_url}'.startsWith('http')) {
                                    window.open('${pelicula.video_url}', '_blank');
                                } else {
                                    window.location.href = '${pelicula.video_url}';
                                }
                            }
                        <\/script>
                    </head>
                    <body>
                        <div class="container">
                            <img src="${pelicula.poster_url}" alt="${pelicula.title}">
                            <h1>${pelicula.title}</h1>
                            <div class="meta">${pelicula.genre} · ${pelicula.duration_minutes} min</div>
                            <div class="desc">${pelicula.description || 'Sin descripción disponible.'}</div>
                            <a href="javascript:void(0)" class="btn-play" onclick="clickReproducir()">▶ Reproducir</a>
                            <button class="btn-back" onclick="window.close()">Volver al inicio</button>
                        </div>
                    </body>
                    </html>
                `);
                win.document.close();
            } catch (error) {
                console.error('Error al abrir ventana:', error);
                alert('Error al abrir los detalles de la película');
            }
            return false;
        }    </script>
    <script src="{{ asset('js/home.js') }}" defer></script>
</head>

<body class="{{ session('dark_mode', true) ? 'dark-mode' : 'light-mode' }}">

    <header class="header">
        <div class="logo">Cinemas<span>AguilasUas</span></div>
        <nav>
            <ul class="menu">
                <li><a href="#seguir-viendo">Seguir Viendo</a></li>
                <li><a href="#accion">Acción</a></li>
                <li><a href="#terror">Terror</a></li>
                <li><a href="#comedia">Comedia</a></li>
            </ul>
        </nav>
        
        <div class="search-trigger-container" style="display: flex; gap: 10px; align-items: center;">
            <div class="search-bar-wrapper" style="position: relative;">
                <input type="text" id="traditionalSearchInput" placeholder="Buscar título..." 
                    style="padding: 8px 12px; border-radius: 20px; border: 1px solid #444; background: #333; color: white; width: 200px; outline: none;">
                <button onclick="buscarPeliculasTradicional()" style="position: absolute; right: 5px; top: 50%; transform: translateY(-50%); background: none; border: none; color: #aaa; cursor: pointer;">🔍</button>
            </div>
            <button class="btn-search-ia-trigger" onclick="openSearchModal()">
                <span>✨</span> Buscador IA
            </button>
        </div>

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
        
        <div id="seccion-resultados-ia" style="display: none; padding: 20px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h2 class="section-title">Resultados de Inteligencia Artificial</h2>
                <button onclick="cerrarResultadosIA()" style="background: transparent; border: 1px solid #aaa; color: white; padding: 5px 15px; border-radius: 4px; cursor: pointer;">✕ Volver al catálogo</button>
            </div>
            <div id="grid-resultados" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;"></div>
        </div>

        <div id="catalogo-original">
            
            @php
                $peliculasPorGenero = [];
                foreach ($peliculas as $pelicula) {
                    $generos = explode(',', $pelicula->genre);
                    foreach ($generos as $g) {
                        $nombreGenero = trim($g);
                        if (!empty($nombreGenero)) {
                            $peliculasPorGenero[$nombreGenero][] = $pelicula;
                        }
                    }
                }
                ksort($peliculasPorGenero);
            @endphp

            @if ($peliculasSeguirViendo->count() > 0)
                <section class="movie-section" id="seguir-viendo">
                    <h2 class="section-title">Seguir Viendo</h2>
                    <div class="movie-carousel">
                        <div class="movie-scroll">
                            @foreach ($peliculasSeguirViendo as $pelicula)
                                <div class="movie-card">
                                    <a href="#" onclick='openMovieTab(@json($pelicula))'>
                                        <img src="{{ $pelicula->poster_url }}" alt="{{ $pelicula->title }}">
                                    </a>
                                    <div class="movie-info">
                                        <h3>{{ $pelicula->title }}</h3>
                                        <p style="font-size:0.9rem;">{{ $pelicula->genre }}</p>
                                        <div class="movie-actions">
                                            <a href="javascript:void(0)" class="btn-play" onclick="logView('{{ $pelicula->id }}', '{{ $pelicula->video_url }}')">▶ Reproducir</a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </section>
            @endif

            @foreach ($peliculasPorGenero as $nombreGenero => $listaPeliculas)
                <section class="movie-section" id="{{ Str::slug($nombreGenero) }}">
                    <h2 class="section-title">{{ $nombreGenero }}</h2>
                    <div class="movie-carousel">
                        <div class="movie-scroll">
                            @foreach ($listaPeliculas as $pelicula)
                                <div class="movie-card" style="position: relative;">
                                   <div style="position: relative;">
                                     <button class="btn-favorite" 
                                         onclick="toggleFavorite(event, '{{ $pelicula->id }}', this)" 
                                          style="position: absolute; top: 10px; right: 10px; z-index: 10; background: rgba(0,0,0,0.5); border-radius: 50%; border: none; width: 35px; height: 35px; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                                           <i class="fa-heart {{ $pelicula->is_favorite ? 'fas' : 'far' }}" 
                                                style="color: {{ $pelicula->is_favorite ? '#ff4b5c' : '#fff' }}; font-size: 1.2rem;">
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
                            @endforeach
                        </div>
                    </div>
                </section>
            @endforeach
        </div>
    </main>

    <footer>
        <p>© 2025 Cinemas Aguilas Uas | Universidad Autónoma de Sinaloa</p>
    </footer>

    <div id="aiSearchModal" class="ai-modal-overlay">
        <div class="ai-modal-content">
            <button class="ai-modal-close" onclick="closeSearchModal()">✕</button>
            <h2 class="ai-modal-title">¿No recuerdas el nombre?</h2>
            <p class="ai-modal-subtitle">Describe la película y nuestra IA la encontrará por ti.</p>
            
            <div class="ai-search-input-group">
                <input type="text" id="aiSearchInput" placeholder="Ej: Película de barcos que se hunden..." autocomplete="off">
                <button class="ai-search-btn" onclick="buscarPeliculasIA()">Buscar</button>
            </div>
        </div>
    </div>

    <script>
        function openSearchModal() {
            const modal = document.getElementById('aiSearchModal');
            modal.style.display = 'flex';
            document.getElementById('aiSearchInput').focus();
        }

        function closeSearchModal() {
            document.getElementById('aiSearchModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('aiSearchModal');
            if (event.target == modal) {
                closeSearchModal();
            }
        }

        async function buscarPeliculasIA() {
            const input = document.getElementById('aiSearchInput');
            const query = input.value.trim();
            const contenedorIA = document.getElementById('seccion-resultados-ia');
            const catalogoNormal = document.getElementById('catalogo-original');
            const grid = document.getElementById('grid-resultados');
            
            if (!query) return;

            closeSearchModal();
            catalogoNormal.style.display = 'none';
            contenedorIA.style.display = 'block';
            grid.innerHTML = '<p style="color:gray; width:100%; text-align:center; padding: 50px;">Consultando a la Inteligencia Artificial...</p>';

            try {
                const response = await fetch(`/api/peliculas?ai_search=${encodeURIComponent(query)}`);
                if (!response.ok) throw new Error('Error en la API');
                const peliculas = await response.json();
                grid.innerHTML = ''; 

                if (peliculas.length === 0) {
                    grid.innerHTML = '<p style="text-align:center; width:100%; padding: 50px;">No se encontraron coincidencias.</p>';
                    return;
                }

                peliculas.forEach(peli => {
                    const peliString = JSON.stringify(peli).replace(/"/g, '&quot;');
                    
                    const card = `
                        <div class="movie-card" style="margin: 10px; width: 200px;"> 
                            <a href="#" onclick='openMovieTab(${peliString})'>
                                <img src="${peli.poster_url}" alt="${peli.title}" style="width:100%; border-radius:8px;">
                            </a>
                            <div class="movie-info">
                                <h3>${peli.title}</h3>
                                <p>${peli.genre}</p>
                            </div>
                        </div>
                    `;
                    grid.innerHTML += card;
                });

            } catch (error) {
                console.error(error);
                grid.innerHTML = '<p style="color:red; text-align:center;">Error de conexión con el cerebro IA.</p>';
            }
        }

        function cerrarResultadosIA() {
            document.getElementById('aiSearchInput').value = '';
            document.getElementById('seccion-resultados-ia').style.display = 'none';
            document.getElementById('catalogo-original').style.display = 'block';
        }

        document.getElementById('aiSearchInput').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') buscarPeliculasIA();
        });

        document.getElementById('traditionalSearchInput').addEventListener('keypress', function (e) {
            if (e.key === 'Enter') buscarPeliculasTradicional();
        });

        async function buscarPeliculasTradicional() {
            const input = document.getElementById('traditionalSearchInput');
            const query = input.value.trim();
            const contenedorResultados = document.getElementById('seccion-resultados-ia'); // Contenedor compartido para la visualización de resultados.
            const catalogoNormal = document.getElementById('catalogo-original');
            const grid = document.getElementById('grid-resultados');
            const tituloSeccion = document.querySelector('.section-title'); // Referencia al elemento de título de la sección.

            if (!query) {
                cerrarResultadosIA(); // Restablecer la interfaz en caso de entrada vacía.
                return;
            }

            catalogoNormal.style.display = 'none';
            contenedorResultados.style.display = 'block';
            tituloSeccion.innerText = `Resultados para: "${query}"`;
            grid.innerHTML = '<p style="color:gray; width:100%; text-align:center; padding: 50px;">Buscando...</p>';

            try {
                const response = await fetch(`/api/peliculas?search=${encodeURIComponent(query)}`);
                if (!response.ok) throw new Error('Error en la API');
                const peliculas = await response.json();
                grid.innerHTML = ''; 

                if (peliculas.length === 0) {
                    grid.innerHTML = '<p style="text-align:center; width:100%; padding: 50px;">No se encontraron películas con ese título.</p>';
                    return;
                }

                peliculas.forEach(peli => {
                    const peliString = JSON.stringify(peli).replace(/"/g, '&quot;');
                    const card = `
                        <div class="movie-card" style="margin: 10px; width: 200px;"> 
                            <a href="#" onclick='openMovieTab(${peliString})'>
                                <img src="${peli.poster_url}" alt="${peli.title}" style="width:100%; border-radius:8px;">
                            </a>
                            <div class="movie-info">
                                <h3>${peli.title}</h3>
                                <p>${peli.genre}</p>
                            </div>
                        </div>
                    `;
                    grid.innerHTML += card;
                });

            } catch (error) {
                console.error(error);
                grid.innerHTML = '<p style="color:red; text-align:center;">Error al buscar.</p>';
            }
        }

        function toggleFavorite(event, movieId, button) {
    event.preventDefault();
    event.stopPropagation();

    const icon = button.querySelector('i');
    const isAdding = icon.classList.contains('far'); // far = no es favorito (corazón vacío)
    
    // URL y Método dinámicos
    const url = `/favoritos/${movieId}`;
    const method = isAdding ? 'POST' : 'DELETE';

    fetch(url, {
        method: method,
        headers: {
            // Importante: Laravel necesita el token CSRF por seguridad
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
        // Si el servidor guardó el cambio, actualizamos la vista
        if (isAdding) {
            icon.classList.replace('far', 'fas');
            icon.style.color = '#ff4b5c';
        } else {
            icon.classList.replace('fas', 'far');
            icon.style.color = '#fff';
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
