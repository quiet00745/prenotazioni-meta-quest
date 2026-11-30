<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    // Pagina principale di Quest: prenotazione dei visori per le pause.
    Route::livewire('prenota', 'pages::bookings.index')->name('bookings.index');
});

require __DIR__.'/settings.php';
