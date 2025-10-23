@extends('layouts.app')
@section('title', 'My To Do List')

@section('content')
<h1 class="mb-4">My To Do List</h1>

<div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    @foreach($todos as $todo)
    <div class="col">
        <div class="card shadow-sm h-100 todo-card">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $todo->title }}</h5>
                <p class="card-text">{{ $todo->description ?? '-' }}</p>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                    <span class="badge 
                        @if($todo->is_done) bg-success @else bg-warning text-dark @endif">
                        @if($todo->is_done)
                        <i class="bi bi-check-circle-fill"></i> Selesai
                        @else
                        <i class="bi bi-hourglass-split"></i> Belum
                        @endif
                    </span>
                    <div class="d-flex gap-2">
                        @if(!$todo->is_done)
                        <form action="{{ route('todos.update', $todo->id) }}" method="POST">
                            @csrf
                            <button class="btn btn-sm btn-primary">
                                <i class="bi bi-check-lg"></i>
                            </button>
                        </form>
                        @endif
                        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">
                                <i class="bi bi-trash-fill"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

<style>
    .todo-card {
        background: linear-gradient(to right, #1f2c44, #162447);
        color: #f0f0f0;
        border-radius: 12px;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .todo-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.4);
    }

    .card-title {
        font-weight: bold;
        text-shadow: 1px 1px 2px #00000055;
    }

    .badge {
        font-weight: 500;
        padding: 0.4em 0.7em;
        font-size: 0.9rem;
    }

    button.btn {
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
@endsection
