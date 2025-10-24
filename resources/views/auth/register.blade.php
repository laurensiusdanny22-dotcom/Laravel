@extends('layouts.app')

@section('content')
<style>
    body {
        transition: background-color 0.3s, color 0.3s;
    }

    /* Mode terang */
    body {
        background-color: #f5f6fa;
        color: #222;
    }

    /* Mode gelap */
    body.dark {
        background-color: #121212;
        color: #eaeaea;
    }

    /* Input form di mode gelap */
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

    .register-card {
        background: #fff;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        width: 400px;
        margin: 50px auto;
        transition: all 0.3s;
    }

    body.dark .register-card {
        background: #1a1a1a;
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.05);
    }

    .btn-register {
        background: linear-gradient(90deg, #0056d6, #0088ff);
        color: white;
        border: none;
        border-radius: 6px;
        width: 100%;
        padding: 10px;
        font-weight: 600;
        transition: 0.3s;
    }

    .btn-register:hover {
        opacity: 0.9;
        transform: translateY(-2px);
    }

    .login-link {
        text-align: center;
        margin-top: 1rem;
    }

    .login-link a {
        color: #0066ff;
        font-weight: 600;
        text-decoration: none;
    }

    .login-link a:hover {
        text-decoration: underline;
    }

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

    .error-text {
        color: #e74c3c;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }
</style>

<div class="container d-flex flex-column align-items-center justify-content-center" style="min-height: 80vh;">
    <h2 class="mb-4">Register Akun Baru</h2>
    <div class="register-card">
        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf

            <!-- NIM -->
            <div class="mb-3">
                <label for="nim">NIM</label>
                <input id="nim" type="text" name="nim" class="form-control" value="{{ old('nim') }}" required placeholder="Masukkan NIM">
                @error('nim')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- Nama Lengkap -->
            <div class="mb-3">
                <label for="fullname">Nama Lengkap</label>
                <input id="fullname" type="text" name="fullname" class="form-control" value="{{ old('fullname') }}" required placeholder="Masukkan nama lengkap">
                @error('fullname')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div class="mb-3">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="Masukkan email">
                @error('email')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tempat Lahir -->
            <div class="mb-3">
                <label for="place_of_birth">Tempat Lahir</label>
                <input id="place_of_birth" type="text" name="place_of_birth" class="form-control" value="{{ old('place_of_birth') }}" placeholder="Masukkan tempat lahir">
                @error('place_of_birth')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tanggal Lahir -->
            <div class="mb-3">
                <label for="date_of_birth">Tanggal Lahir</label>
                <input id="date_of_birth" type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}">
                @error('date_of_birth')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password">Password</label>
                <input id="password" type="password" name="password" class="form-control" required placeholder="Masukkan password">
                @error('password')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <!-- Konfirmasi Password -->
            <div class="mb-3">
                <label for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
            </div>

            <!-- Foto Profil -->
            <div class="mb-3">
                <label for="photo">Foto Profil (Opsional)</label>
                <input id="photo" type="file" name="photo" class="form-control">
                @error('photo')
                    <p class="error-text">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-register">Daftar</button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </div>
</div>

<footer>
    © 2025 My Dashboard — by Danny
</footer>

<script>
    // Toggle Dark Mode
    const toggleButton = document.createElement('button');
    toggleButton.innerText = '🌓 Mode';
    toggleButton.classList.add('theme-toggle');
    toggleButton.style.position = 'fixed';
    toggleButton.style.top = '15px';
    toggleButton.style.right = '15px';
    document.body.appendChild(toggleButton);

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
