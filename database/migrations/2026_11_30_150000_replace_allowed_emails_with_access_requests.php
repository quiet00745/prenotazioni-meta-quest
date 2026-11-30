<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Decisione degli autori (30/11): non più un elenco di email autorizzate,
 * ma richieste di accesso che il prof accetta o rifiuta.
 * Ogni utente ha uno stato: in_attesa, approvato o rifiutato.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('status', 20)->default('in_attesa')->after('role');
        });

        Schema::dropIfExists('allowed_emails');
    }

    public function down(): void
    {
        Schema::create('allowed_emails', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->string('classe', 10)->nullable();
            $table->string('role', 20)->default('studente');
            $table->timestamps();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
};
