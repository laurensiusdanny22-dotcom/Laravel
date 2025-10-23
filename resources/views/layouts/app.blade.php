<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') | My Notes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364); /* gradasi gelap biru-tegas */
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            color: #f0f0f0;
        }

        nav.navbar {
            background-color: #1a1a2e; /* navbar gelap */
            box-shadow: 0 4px 6px rgba(0,0,0,0.3);
        }

        nav .navbar-brand {
            font-family: 'Segoe UI', sans-serif;
            font-size: 1.8rem;
            font-weight: bold;
            color: #f9d342 !important; /* warna emas elegan */
            letter-spacing: 1px;
        }

        nav .nav-link {
            color: #f0f0f0 !important;
            font-weight: 500;
        }

        nav .nav-link:hover {
            color: #f9d342 !important;
        }

        footer {
            background-color: #1a1a2e;
            color: #f9d342;
            text-align: center;
            padding: 1rem 0;
            margin-top: auto;
            font-weight: 500;
        }

        .container {
            padding-top: 2rem;
            padding-bottom: 2rem;
        }

        .card {
            background-color: #162447;
            color: #f0f0f0;
            border: none;
        }

        table {
            background-color: #162447;
            color: #f0f0f0;
        }

        table th {
            background-color: #1a1a2e;
            color: #f9d342;
        }

        table td {
            vertical-align: middle;
        }

        .badge-warning {
            background-color: #f9d342;
            color: #1a1a2e;
        }

        .btn-primary {
            background-color: #f9d342;
            border-color: #f9d342;
            color: #1a1a2e;
        }

        .btn-primary:hover {
            background-color: #ffd84d;
            border-color: #ffd84d;
            color: #1a1a2e;
        }

        h1 {
            font-family: 'Segoe UI', sans-serif;
            font-weight: bold;
            text-shadow: 1px 1px 3px #00000088;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('todos.index') }}">My Notes</a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('todos.index') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('todos.create') }}">Buat To Do List</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success rounded-3">{{ session('success') }}</div>
    @endif

    @yield('content')
</div>

<footer>
    Semangat Jangan Lupa Mengerjakan Tugasnya
</footer>

</body>
</html>
