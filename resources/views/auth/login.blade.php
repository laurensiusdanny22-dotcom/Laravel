@extends('layouts.app')

@section('content')
<style>
    /* 🌗 Transisi lembut antar mode */
    body {
        transition: background-color 0.3s, color 0.3s;
    }

    /* 🌞 Mode terang */
    body {
        background-color: #f5f6fa;
        color: #222;
    }

    /* 🌙 Mode gelap */
    body.dark {
        background-color: #121212;
        color: #eaeaea;
    }

    /* 🌙 Input form di mode gelap */
    body.dark input,
    body.dark select,
    body.dark textarea {
        background-color: #1e1e1e;
        color: #fff;
        border: 1px solid #444;
    }

    body.dark ::placeholder {
        color: #bbb;
    }

    body.dark label {
        color: #ddd;
    }

    /* 🧱 Box form */
    .login-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        width: 380px;
        margin: 50px auto;
        transition: all 0.3s;
    }

    body.dark .login-card {
        background: #1a1a1a;
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
    }

    /* Tombol Login */
    .btn-login {
        background: linear-gradient(90deg, #0056d6, #0088ff);
        color: white;
        border: none;
        border-radius: 6px;
        width: 100%;
        padding: 10px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-login:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    /* Link Register */
    .register-link {
        text-align: center;
        margin-top: 1rem;
    }

    .register-link a {
        color: #0066ff;
        font-weight: 600;
        text-decoration: none;
    }

    .register-link a:hover {
        text-decoration: underline;
    }

    /* 🌙 Toggle mode tombol */
    .theme-toggle {
        background: transparent;
        border: 2px solid #ccc;
        border-radius: 8px;
        padding: 6px 10px;
        cursor: pointer;
        font-size: 16px;
        transition: 0.3s;
    }

    body.dark .theme-toggle {
        border-color: #888;
        color: #fff;
    }

    footer {
        text-align: center;
        padding: 15px;
        background: linear-gradient(90deg, #003d99, #0066ff);
        color: white;
        position: fixed;
        width: 100%;
        bottom: 0;
        font-size: 14px;
    }
</style>

<div class="container d-flex flex-column align-items-center justify-content-center" style="min-height: 80vh;">
    <h2 class="mb-4">Login</h2>
    <div class="login-card">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" class="form-control" required autofocus placeholder="Masukkan email">
            </div>

            <div class="mb-3">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" class="form-control" required placeholder="Masukkan password">
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="remember" class="form-check-input" id="remember">
                <label class="form-check-label" for="remember">Ingat Saya</label>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="register-link">
            Belum punya akun? <a href="{{ route('register') }}">Register</a>
        </div>
    </div>
</div>

<footer>
    © 2025 My Dashboard — by Danny
</footer>

<script>
    // 🌙 Toggle Dark Mode
    const toggleButton = document.createElement('button');
    toggleButton.innerText = '🌓 Mode';
    toggleButton.classList.add('theme-toggle');
    toggleButton.style.position = 'fixed';
    toggleButton.style.top = '15px';
    toggleButton.style.right = '15px';
    document.body.appendChild(toggleButton);

    // Cek preferensi user dari localStorage
    if (localStorage.getItem('theme') === 'dark') {
        document.body.classList.add('dark');
    }

    toggleButton.addEventListener('click', () => {
        document.body.classList.toggle('dark');
        if (document.body.classList.contains('dark')) {
            localStorage.setItem('theme', 'dark');
        } else {
            localStorage.setItem('theme', 'light');
        }
    });
</script>
@endsection
