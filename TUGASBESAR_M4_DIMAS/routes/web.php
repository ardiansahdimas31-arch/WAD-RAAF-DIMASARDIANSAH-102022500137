<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LapanganController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman beranda publik (welcome.blade.php)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Route untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', function (Request $request) {
        $validated =$request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'staff',
        ]);

        Auth::login($user);

        return redirect()->route('lapangan.index')->with('success', 'Akun berhasil dibuat.');
    })->name('register.post');
});

// Route yang wajib login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        return redirect()->route('lapangan.index');
    })->name('dashboard');

    Route::get('/lapangan', [LapanganController::class, 'index'])->name('lapangan.index');
    Route::resource('lapangan', LapanganController::class)->except(['index']);
});