<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Prenotazioni di un visore per una pausa in una data precisa.
 * Le regole (visore occupato, una prenotazione attiva, turno saltato, 30 minuti)
 * sono controllate nel codice, non qui.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('headset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('break_id')->constrained('breaks')->cascadeOnDelete();
            $table->date('date');                           // il giorno della pausa
            $table->timestamp('cancelled_at')->nullable();  // annullata: resta nello storico
            $table->timestamps();

            // Ricerca veloce di "chi ha questo visore in questo giorno".
            $table->index(['headset_id', 'date']);
            $table->index(['user_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
