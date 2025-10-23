<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My Dream My Journey')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        /* ==== VIDEO BACKGROUND ==== */
        #bg-video {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            z-index: -2;
            opacity: 0;
            animation: fadeIn 2s forwards;
        }

        .overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.4);
            z-index: -1;
        }

        @keyframes fadeIn { to { opacity: 1; } }

        /* ==== NAVBAR ==== */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            padding: 15px 30px;
            z-index: 10;
        }

        .navbar .logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            color: #fff;
            font-weight: bold;
        }

        .navbar .logo img {
            height: 50px;
            width: 50px;
            border-radius: 50%;
            border: 2px solid #fff;
            box-shadow: 0 2px 6px rgba(0,0,0,0.5);
            object-fit: cover;
            margin-right: 10px;
            transition: transform 0.3s;
        }

        .navbar .logo img:hover { transform: scale(1.1); }

        .center-link {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.3s;
        }

        .center-link:hover { color: #f0a500; }

        .navbar nav ul {
            display: flex;
            gap: 20px;
            list-style: none;
        }

        .navbar nav ul li {
            opacity: 0;
            transform: translateY(-10px);
            animation: menuFadeIn 0.5s forwards;
        }

        .navbar nav ul li:nth-child(1) { animation-delay: 0.3s; }
        .navbar nav ul li:nth-child(2) { animation-delay: 0.5s; }
        .navbar nav ul li:nth-child(3) { animation-delay: 0.7s; }
        .navbar nav ul li:nth-child(4) { animation-delay: 0.9s; }

        .navbar nav ul li a {
            color: #fff;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .navbar nav ul li a:hover { color: #f0a500; }

        @keyframes menuFadeIn { to { opacity:1; transform: translateY(0); } }

        /* ==== HERO SECTION ==== */
        .hero {
            position: relative;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: #fff;
            z-index: 1;
        }

        .hero-overlay {
            background: rgba(0,0,0,0.5);
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-content h1 {
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
        }

        .hero-content p {
            font-size: 1.5rem;
            margin-bottom: 30px;
        }

        .btn-cta {
            background: #f0a500;
            color: #fff;
            padding: 12px 30px;
            text-decoration: none;
            font-weight: 600;
            border-radius: 25px;
            transition: background 0.3s;
        }

        .btn-cta:hover { background: #ffbf47; }

        /* ==== CONTENT ==== */
        .content {
            position: relative;
            z-index: 2; /* supaya muncul di atas overlay/video */
            padding-top: 120px; /* untuk navbar fixed */
        }

        /* ==== FOOTER ==== */
        .footer {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 20px;
            color: #fff;
            background: rgba(0,0,0,0.3);
        }

        /* ==== RESPONSIVE ==== */
        @media (max-width: 768px) {
            .navbar nav ul {
                flex-direction: column;
                background: rgba(0,0,0,0.6);
                position: absolute;
                top: 70px;
                right: 30px;
                padding: 10px;
                display: none;
            }

            .navbar nav ul.show { display: flex; }

            .hero-content h1 { font-size: 2.2rem; }
            .hero-content p { font-size: 1.2rem; }
        }
    </style>
</head>
<body>
    {{-- VIDEO BACKGROUND --}}
    <video autoplay muted loop id="bg-video">
        <source src="{{ asset('image/video.mp4') }}" type="video/mp4">
        Your browser does not support HTML5 video.
    </video>

    {{-- OVERLAY --}}
    <div class="overlay"></div>

    {{-- NAVBAR --}}
    <header class="navbar">
        <a href="{{ route('home') }}" class="logo">
            <img src="{{ asset('image/puncak.jpg') }}" alt="Logo My Dream">
            <span>My Dream My Journey</span>
        </a>
        <nav>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('service') }}">Service</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>
    </header>

    {{-- HERO SECTION hanya di Home --}}
    @if(Route::currentRouteName() == 'home')
    <section class="hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1>Reach the Top of Your Dreams</h1>
                <p>Join us on the journey to conquer the 7 Summits Indonesia!</p>
                <a href="{{ route('about') }}" class="btn-cta">Explore More</a>
            </div>
        </div>
    </section>
    @endif

    {{-- KONTEN HALAMAN --}}
    <main class="content">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="footer">
        <p>© 2025 My Dream My Journey. All rights reserved.</p>
        <p>Follow us: <a href="https://instagram.com/dann_ylaurensius" target="_blank">@mydreamjourney.id</a></p>
    </footer>
</body>
</html>
