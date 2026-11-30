<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Le pause di ogni trimestre, per classe. Si ripetono ogni settimana:
 * es. "1° trimestre, 4B, lunedì, 2ª pausa, 10:50-11:05".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('breaks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('term_id')->constrained()->cascadeOnDelete();
            $table->string('classe', 10);                    // '4B' o 'IFTS'
            $table->unsignedTinyInteger('weekday');          // 1 = lunedì ... 6 = sabato
            $table->unsignedTinyInteger('position');         // numero del turno nella giornata: 1, 2, 3...
            $table->time('starts_at');
            $table->time('ends_at');
            $table->timestamps();

            // Nello stesso trimestre una classe non può avere due "2ª pausa del lunedì".
            $table->unique(['term_id', 'classe', 'weekday', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('breaks');
    }
};
