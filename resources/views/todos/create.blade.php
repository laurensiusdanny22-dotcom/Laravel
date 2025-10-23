@extends('layouts.app')
@section('title', 'Buat To Do List ')

@section('content')
<h1 class="mb-4">Buat To do List Baru</h1>

<div class="card p-4 shadow-sm">
    <form action="{{ route('todos.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Judul</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Keterangan</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_done" class="form-check-input" id="is_done">
            <label class="form-check-label" for="is_done">Selesai</label>
        </div>

        <button class="btn btn-primary">Simpan</button>
    </form>
</div>
@endsection
