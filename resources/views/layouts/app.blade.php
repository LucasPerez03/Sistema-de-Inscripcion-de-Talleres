<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'Centro Cultural El Faro')</title>
    <script>
        (function () {
            var storedTheme = localStorage.getItem('el-faro-theme');
            var preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.setAttribute('data-theme', storedTheme || preferredTheme);
        })();
    </script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Material+Symbols+Outlined" rel="stylesheet">
    <link href="{{ asset('css/estilos.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">

    <nav class="navbar navbar-expand-lg navbar-dark site-nav">
        <div class="container">
            <a class="navbar-brand site-brand" href="{{ route('inicio') }}">
                <span class="brand-mark material-symbols-outlined" aria-hidden="true">flare</span>
                <span>Centro Cultural <strong>El Faro</strong></span>
            </a>
            <button class="navbar-toggler site-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navPrincipal" aria-controls="navPrincipal" aria-expanded="false" aria-label="Abrir menú">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navPrincipal">
                <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('inicio') ? 'active' : '' }}" href="{{ route('inicio') }}">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('talleres.publico', 'talleres.detalle') ? 'active' : '' }}" href="{{ route('talleres.publico') }}">Talleres</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contacto') ? 'active' : '' }}" href="{{ route('contacto') }}">Contacto</a>
                    </li>
                    <li class="nav-item ms-lg-3">
                        <a class="btn btn-outline-light btn-sm nav-management" href="{{ route('talleres.index') }}">
                            <span class="material-symbols-outlined" aria-hidden="true">tune</span> Gestión
                        </a>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="theme-toggle" id="theme-toggle" aria-label="Cambiar a modo oscuro" aria-pressed="false">
                            <span class="theme-toggle-track" aria-hidden="true">
                                <span class="theme-toggle-icon material-symbols-outlined">dark_mode</span>
                            </span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container page-main flex-grow-1">
        @if (session('exito'))
            <div class="alert alert-success alert-dismissible fade show site-alert" role="alert">
                {{ session('exito') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show site-alert" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="site-footer mt-auto">
        <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
            <span>&copy; {{ date('Y') }} Centro Cultural El Faro</span>
            <span class="footer-note">Un lugar para aprender, crear y encontrarse.</span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            var root = document.documentElement;
            var toggle = document.getElementById('theme-toggle');
            if (!toggle) return;

            function updateThemeButton() {
                var dark = root.getAttribute('data-theme') === 'dark';
                toggle.setAttribute('aria-pressed', dark ? 'true' : 'false');
                toggle.setAttribute('aria-label', dark ? 'Cambiar a modo claro' : 'Cambiar a modo oscuro');
                toggle.querySelector('.theme-toggle-icon').textContent = dark ? 'light_mode' : 'dark_mode';
            }

            updateThemeButton();

            toggle.addEventListener('click', function () {
                var nextTheme = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                root.setAttribute('data-theme', nextTheme);
                localStorage.setItem('el-faro-theme', nextTheme);
                updateThemeButton();
            });
        })();
    </script>
</body>
</html>