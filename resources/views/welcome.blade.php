<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #ffffff;
            color: #212529;
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* 🔹 Navbar */
        nav {
            background: linear-gradient(90deg, #002f6c, #4a90e2);
            box-shadow: 0 3px 10px rgba(0,0,0,0.15);
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: 700;
            font-size: 1.4rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .nav-link {
            color: #fff !important;
            font-weight: 500;
            margin-left: 10px;
            transition: 0.3s;
        }

        .nav-link:hover {
            color: #d1e7ff !important;
        }

        /* 🔹 Hero Section */
        .hero {
            display: flex;
            align-items: center;
            justify-content: center;
            flex: 1;
            text-align: left;
            background: #fff;
            padding: 60px 10%;
            gap: 60px;
        }

        .hero-text {
            flex: 1;
            animation: fadeIn 1s ease-in-out;
        }

        .hero-text h1 {
            font-size: 2.8rem;
            font-weight: 700;
            color: #003366;
            text-shadow: 1px 1px 4px rgba(0,0,0,0.1);
        }

        .hero-text p {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 30px;
        }

        .btn-container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 25px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: inline-block;
        }

        /* 🔹 Tombol */
        .btn-custom {
            padding: 10px 25px;
            border-radius: 30px;
            font-weight: 600;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .btn-login {
            background: #4a90e2;
            color: #fff;
            box-shadow: 0 4px 10px rgba(74,144,226,0.4);
        }

        .btn-login:hover {
            background: #003366;
            color: #fff;
            transform: scale(1.05);
        }

        .btn-register {
            background: #fff;
            color: #003366;
            border: 2px solid #4a90e2;
            box-shadow: 0 4px 10px rgba(74,144,226,0.3);
        }

        .btn-register:hover {
            background: #4a90e2;
            color: #fff;
            transform: scale(1.05);
        }

        /* 🔹 Ilustrasi */
        .hero img {
            width: 450px;
            max-width: 100%;
            animation: fadeInRight 1.2s ease-in-out;
        }

        /* 🔹 Footer */
        footer {
            background: linear-gradient(90deg, #002f6c, #4a90e2);
            color: #fff;
            text-align: center;
            padding: 15px 0;
            font-size: 0.9rem;
            box-shadow: 0 -3px 10px rgba(0,0,0,0.1);
        }

        /* ✨ Animasi */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(50px); }
            to { opacity: 1; transform: translateX(0); }
        }
    </style>
</head>

<body>

    <!-- 🔹 Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">My Dashboard</a>

            <div class="ms-auto">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-login btn-custom me-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-register btn-custom">Register</a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-login btn-custom">Dashboard</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- 🔹 Hero Section -->
    <section class="hero">
        <div class="hero-text">
            <h1>Selamat Datang di My Dashboard</h1>
            <p>Kelola data pengguna dan aktivitasmu dengan mudah dan cepat.</p>

            <div class="btn-container mt-3">
                @guest
                    <a href="{{ route('login') }}" class="btn btn-login btn-custom me-3">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-register btn-custom">Register</a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-login btn-custom">Ke Dashboard</a>
                @endauth
            </div>
        </div>

        <div class="hero-image">
            <img src="{{ asset('image/qwer.png') }}" alt="Qwer">
        </div>
    </section>

    <!-- 🔹 Footer -->
    <footer>
        © {{ date('Y') }} My Dashboard — by Danny
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
