<?php 

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;

// ===============================
// HOMEPAGE
// ===============================
Route::get('/', function () {
    return view('home');
})->name('home');

// ===============================
// FIX BREEZE: Required dummy dashboard
// ===============================
Route::get('/dashboard', function () {
    // Kita redirect saja ke homepage biar aman
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// ===============================
// ADMIN DASHBOARD
// ===============================
Route::get('/admin/dashboard', function () {
    return view('admin.dashboard');
})->middleware(['auth'])->name('admin.dashboard');

// CRUD USER UNTUK ADMIN
Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
});

// ===============================
// EDITOR DASHBOARD
// ===============================
Route::get('/editor/dashboard', function () {
    return view('editor.dashboard');
})->middleware(['auth'])->name('editor.dashboard');

// ===============================
// USER PROFILE (Breeze)
// ===============================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ===============================
// AUTH ROUTES (Breeze)
// ===============================
require __DIR__.'/auth.php';