@extends('layouts.app')

@section('title', 'Dashboard | Simple Dashboard')

@section('content')

{{-- ✅ ALERT NOTIFIKASI --}}
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show text-center mx-auto" role="alert" style="max-width: 600px;">
    <strong>✅ {{ session('success') }}</strong>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<style>
    body {
        background: linear-gradient(135deg, #4a90e2, #7b4397);
    }

    .dashboard-container {
        text-align: center;
        color: #fff;
        text-shadow: 1px 1px 4px rgba(0,0,0,0.3);
        padding-bottom: 40px;
    }

    .card {
        background-color: rgba(255, 255, 255, 0.9);
        color: #000;
        border-radius: 15px;
        border: none;
    }

    .profile-img {
        width: 130px;
        height: 130px;
        object-fit: cover;
        border-radius: 50%;
        border: 3px solid #fff;
        box-shadow: 0 3px 8px rgba(0,0,0,0.3);
    }

    .btn-primary {
        background: linear-gradient(90deg, #7b4397, #4a90e2);
        border: none;
        transition: 0.3s;
    }

    .btn-primary:hover {
        transform: scale(1.05);
        background: linear-gradient(90deg, #4a90e2, #7b4397);
    }

    /* ✅ Tambahan untuk memperbaiki modal form */
    .modal-content {
        background-color: #ffffff;
        color: #000;
        border-radius: 15px;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        background: linear-gradient(90deg, #4a90e2, #7b4397);
        color: #fff;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    .modal-title {
        font-weight: bold;
    }

    .form-label {
        color: #333 !important; /* biar tulisan label terlihat jelas */
        font-weight: 600;
    }

    .form-control {
        color: #000 !important;
        background-color: #f8f9fa;
        border: 1px solid #ccc;
        border-radius: 8px;
        padding: 10px;
        transition: border 0.2s;
    }

    .form-control:focus {
        border-color: #7b4397;
        box-shadow: 0 0 5px rgba(123, 67, 151, 0.4);
    }

    .modal-footer {
        border-top: none;
        background-color: #f8f9fa;
    }
</style>


<div class="dashboard-container">
    <h1 class="fw-bold display-5 mb-3">Selamat Datang di Dashboard Kamu 👋</h1>
    <p class="lead mb-4">
        Halo, <strong>{{ Auth::user()->fullname ?? Auth::user()->name }}</strong>!  
        Berikut data singkat akunmu:
    </p>

    {{-- Card Data User --}}
    <div class="card shadow-lg p-4 mx-auto" style="max-width: 500px;">
        <div class="card-body text-start">
            <p><strong>NIM:</strong> {{ Auth::user()->nim ?? '-' }}</p>
            <p><strong>Nama Lengkap:</strong> {{ Auth::user()->fullname ?? Auth::user()->name }}</p>
            <p><strong>Email:</strong> {{ Auth::user()->email }}</p>
            <p><strong>Tempat Lahir:</strong> {{ Auth::user()->place_of_birth ?? '-' }}</p>
            <p><strong>Tanggal Lahir:</strong> {{ Auth::user()->date_of_birth ?? '-' }}</p>

            @if(Auth::user()->photo)
                <p><strong>Foto Profil:</strong></p>
                <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Foto Profil" class="profile-img mb-3">
            @endif

            <div class="text-center mt-3">
                <button type="button" class="btn btn-primary px-4" data-bs-toggle="modal" data-bs-target="#editModal">
                    Edit Profil
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Modal Edit Profil --}}
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="modal-header">
          <h5 class="modal-title" id="editModalLabel">Edit Profil</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label for="nim" class="form-label">NIM</label>
            <input type="text" class="form-control" name="nim" id="nim"
                   value="{{ Auth::user()->nim }}">
          </div>

          <div class="mb-3">
            <label for="fullname" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" name="fullname" id="fullname"
                   value="{{ Auth::user()->fullname }}">
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" name="email" id="email"
                   value="{{ Auth::user()->email }}">
          </div>

          <div class="mb-3">
            <label for="place_of_birth" class="form-label">Tempat Lahir</label>
            <input type="text" class="form-control" name="place_of_birth" id="place_of_birth"
                   value="{{ Auth::user()->place_of_birth }}">
          </div>

          <div class="mb-3">
            <label for="date_of_birth" class="form-label">Tanggal Lahir</label>
            <input type="date" class="form-control" name="date_of_birth" id="date_of_birth"
                   value="{{ Auth::user()->date_of_birth }}">
          </div>

          <div class="mb-3">
            <label for="photo" class="form-label">Foto Profil (Opsional)</label>
            <input type="file" class="form-control" name="photo" id="photo" accept="image/*">
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

{{-- Script untuk auto hide alert --}}
<script>
  document.addEventListener('DOMContentLoaded', () => {
    const alert = document.querySelector('.alert');
    if (alert) {
      setTimeout(() => {
        const bsAlert = new bootstrap.Alert(alert);
        bsAlert.close();
      }, 3000); // hilang otomatis setelah 3 detik
    }
  });
</script>
@endsection
