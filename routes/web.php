<?php

use App\Http\Controllers\GoogleLoginController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

// Accedi con Google (solo per chi non ha già fatto il login).
Route::middleware('guest')->group(function () {
    Route::get('auth/google', [GoogleLoginController::class, 'redirect'])->name('google.redirect');
    Route::get('auth/google/callback', [GoogleLoginController::class, 'callback'])->name('google.callback');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Pagina principale di Quest: prenotazione dei visori per le pause.
    Route::livewire('prenota', 'pages::bookings.index')->name('bookings.index');

    // Amministrazione orari: solo prof e subadmin con il permesso "gestire_orari".
    Route::middleware('can:gestire_orari')->prefix('admin')->name('admin.')->group(function () {
        Route::livewire('trimestri', 'pages::admin.terms')->name('terms');
        Route::livewire('trimestri/{term}/pause', 'pages::admin.breaks')->name('breaks');
    });
});

require __DIR__.'/settings.php';
