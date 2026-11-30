<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Prestiti di un visore da portare a casa.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('headset_id')->constrained()->cascadeOnDelete();
            $table->date('pickup_date');                 // ritiro a fine lezioni di questo giorno
            $table->dateTime('due_at');                  // da riportare entro l'inizio delle lezioni del giorno di scuola dopo
            // in_attesa, approvato, rifiutato, riconsegnato, in_ritardo
            $table->string('status', 20)->default('in_attesa');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
