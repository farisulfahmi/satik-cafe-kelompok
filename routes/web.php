<?php

use App\Http\Controllers\MenuCategoryController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PublicMenuController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Halaman publik Menu QR & Profil UMKM (bisa diakses tanpa login)
Route::get('/', [PublicMenuController::class, 'index'])->name('public.landing');

// Dashboard setelah login (semua peran terautentikasi: owner, head_barista, barista)
Route::get('/dashboard', function () {
    return view('owner.dashboard');
})->middleware('auth')->name('dashboard');

// Autentikasi staf
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', function (Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    })->name('login.attempt');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

// CRUD Master Data Kategori & Menu (khusus owner; barista & head_barista diblokir jika belum ditambahkan)
Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::resource('categories', MenuCategoryController::class)->except(['show']);
    Route::resource('menus', MenuController::class)->except(['show']);
});