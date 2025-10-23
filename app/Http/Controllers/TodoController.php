<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    // Menampilkan daftar Todo
    public function index() {
        $todos = Todo::orderBy('created_at', 'desc')->get();
        return view('todos.index', compact('todos'));
    }

    // Form buat Todo baru
    public function create() {
        return view('todos.create');
    }

    // Simpan Todo baru
    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255'
        ]);

        $todo = Todo::create([
            'title' => $request->title,
            'description' => $request->description,
            'is_done' => $request->has('is_done'),
            'completed_at' => $request->has('is_done') ? now() : null,
        ]);

        return redirect()->route('todos.index')->with('success', 'To do List berhasil dibuat!');
    }

    // Tandai Todo selesai
    public function update($id) {
        $todo = Todo::findOrFail($id);
        $todo->update([
            'is_done' => true,
            'completed_at' => now(),
        ]);

        return redirect()->route('todos.index')->with('success', 'To do List selesai!');
    }

    // Hapus Todo
    public function destroy($id) {
        $todo = Todo::findOrFail($id);
        $todo->delete();

        return redirect()->route('todos.index')->with('success', 'To do List dihapus!');
    }
}
