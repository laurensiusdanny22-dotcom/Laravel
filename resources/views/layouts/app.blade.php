<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Simple Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        html, body {
            height: 100%;
            margin: 0;
            transition: background-color 0.5s, color 0.5s;
        }

        body {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        main {
            flex: 1;
        }

        nav {
            backdrop-filter: blur(10px);
            transition: background-color 0.5s;
        }

        footer {
            background-color: #000;
            color: #fff;
            text-align: center;
            padding: 10px 0;
            margin-top: auto;
            font-size: 0.9rem;
        }

        /* MODE TERANG */
        body.light-mode {
            background-color: #f8f9fa;
            color: #212529;
        }

        nav.light-mode {
            background-color: rgba(255, 255, 255, 0.8);
        }

        .navbar-brand.light {
            color: #000 !important;
        }

        /* MODE GELAP */
        body.dark-mode {
            background-color: #121212;
            color: #f8f9fa;
        }

        nav.dark-mode {
            background-color: rgba(0, 0, 0, 0.7);
        }

        .navbar-brand.dark {
            color: #fff !important;
        }

        /* Tombol toggle */
        .btn-toggle {
            border: none;
            background: transparent;
            color: inherit;
            font-size: 1.3rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-toggle:hover {
            transform: rotate(15deg);
        }
    </style>
</head>
<body class="light-mode">

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg light-mode shadow-sm">
        <div class="container">
            <a id="brandText" class="navbar-brand fw-bold light" href="{{ url('/') }}">
                Simple Dashboard
            </a>

            <div class="d-flex align-items-center ms-auto">
                <button id="modeToggle" class="btn-toggle me-3" title="Toggle Dark Mode">🌙</button>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-outline-primary btn-sm me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Register</a>
                @endguest

                @auth
                    <a href="{{ url('/') }}" class="btn btn-success btn-sm me-2">Dashboard</a>
                    <a href="{{ route('logout') }}" class="btn btn-danger btn-sm"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                       Logout
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                        @csrf
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <!-- KONTEN -->
    <main class="container my-5">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer>
        © {{ date('Y') }} Simple Dashboard — by Danny
    </footer>

    <!-- SCRIPT MODE -->
    <script>
        const modeToggle = document.getElementById('modeToggle');
        const body = document.body;
        const nav = document.querySelector('nav');
        const brandText = document.getElementById('brandText');

        const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
        if (prefersDark) {
            body.classList.replace('light-mode', 'dark-mode');
            nav.classList.replace('light-mode', 'dark-mode');
            brandText.classList.replace('light', 'dark');
            modeToggle.textContent = '☀️';
        }

        modeToggle.addEventListener('click', () => {
            const isDark = body.classList.contains('dark-mode');
            body.classList.toggle('dark-mode', !isDark);
            body.classList.toggle('light-mode', isDark);
            nav.classList.toggle('dark-mode', !isDark);
            nav.classList.toggle('light-mode', isDark);
            brandText.classList.toggle('dark', !isDark);
            brandText.classList.toggle('light', isDark);
            modeToggle.textContent = isDark ? '🌙' : '☀️';
        });
    </script>
</body>
</html>
