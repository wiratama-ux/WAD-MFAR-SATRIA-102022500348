<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BahanController;

Route::get('/', [BahanController::class, 'index'])->name('bahan.index');
Route::get('/tambah', [BahanController::class, 'create'])->name('bahan.create');
Route::post('/tambah', [BahanController::class, 'store'])->name('bahan.store');
Route::get('/edit/{id}', [BahanController::class, 'edit'])->name('bahan.edit');
Route::put('/edit/{id}', [BahanController::class, 'update'])->name('bahan.update');
Route::delete('/hapus/{id}', [BahanController::class, 'destroy'])->name('bahan.destroy');