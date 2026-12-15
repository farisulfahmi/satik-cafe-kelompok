<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Tampilkan halaman dashboard saat membuka URL utama /
Route::get('/', function () {
    return view('owner.dashboard');
})->middleware(['auth', 'role:owner'])->name('public.landing');

// Atau jika ingin /dashboard juga mengarah ke halaman yang sama
Route::get('/dashboard', function () {
    return view('owner.dashboard');
})->middleware(['auth', 'role:owner'])->name('dashboard');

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