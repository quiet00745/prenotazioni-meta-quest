<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Elenco delle email che possono entrare nell'app (solo 4B, IFTS e prof).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allowed_emails', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('classe', 10)->nullable();          // '4B', 'IFTS' o vuoto per il prof
            $table->string('role', 20)->default('studente');   // ruolo assegnato al primo accesso
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allowed_emails');
    }
};
