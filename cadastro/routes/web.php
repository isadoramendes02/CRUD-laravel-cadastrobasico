<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;

// LISTAR
Route::get('/registros', [RegisterController::class, 'index'])->name('registros.index');

// CRIAR
Route::get('/registros/criar', [RegisterController::class, 'create'])->name('registros.create');
Route::post('/registros', [RegisterController::class, 'store'])->name('registros.store');

// EDITAR
Route::get('/registros/{id}/editar', [RegisterController::class, 'edit'])->name('registros.edit');
Route::put('/registros/{id}', [RegisterController::class, 'update'])->name('registros.update');

// DELETAR
Route::delete('/registros/{id}', [RegisterController::class, 'destroy'])->name('registros.destroy');
