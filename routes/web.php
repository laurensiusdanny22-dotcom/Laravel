<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', [TodoController::class, 'index'])->name('todos.index');
Route::get('/create', [TodoController::class, 'create'])->name('todos.create');
Route::post('/store', [TodoController::class, 'store'])->name('todos.store');
Route::post('/update/{id}', [TodoController::class, 'update'])->name('todos.update');
Route::delete('/delete/{id}', [TodoController::class, 'destroy'])->name('todos.destroy');
