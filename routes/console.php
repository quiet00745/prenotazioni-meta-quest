<?php

use App\Services\LoanService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/**
 * Controlla i prestiti a casa scaduti: diventano "in ritardo" e l'allievo viene bloccato (R27, R28).
 * Si può lanciare a mano: php artisan quest:check-loans
 */
Artisan::command('quest:check-loans', function (LoanService $loans) {
    $count = $loans->markOverdue();
    $this->info($count === 0 ? 'Nessun prestito in ritardo.' : "{$count} prestiti segnati in ritardo.");
})->purpose('Segna in ritardo i prestiti non riconsegnati in tempo e blocca gli allievi');

// Con "php artisan schedule:work" (o il cron sul server) il controllo parte da solo ogni 5 minuti.
Schedule::command('quest:check-loans')->everyFiveMinutes();
