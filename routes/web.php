<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AlatOlahragaController;
use Illuminate\Support\Facades\Route;
use App\Models\AlatOlahraga;

Route::resource('alat', AlatOlahragaController::class);
Route::resource('peminjaman', PeminjamanController::class);
Route::get('/', function () {
    $alat = AlatOlahraga::all();
    return view('welcome', compact('alat'));
})->name('home');

Route::get('/dashboard', function () {
    $forms = \App\Models\Peminjaman::all();
    return view('dashboard', compact('forms'));
})->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/pinjam/{id}', [PeminjamanController::class, 'create'])->name('pinjam.form');
Route::post('/pinjam', [PeminjamanController::class, 'store'])->name('pinjam.store');
Route::get('/pinjam/{id}', [PeminjamanController::class, 'create'])->name('pinjam.form');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin/peminjaman')->group(function () {
    Route::get('/', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::put('/{id}/approve', [PeminjamanController::class, 'approve'])->name('pinjam.approve');
    Route::put('/{id}/decline', [PeminjamanController::class, 'decline'])->name('pinjam.decline');
});


require __DIR__.'/auth.php';
