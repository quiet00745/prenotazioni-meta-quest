<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Aggiunge alla tabella users i campi che servono a Quest.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Id dell'account Google: si riempie al primo "Accedi con Google".
            $table->string('google_id')->nullable()->unique()->after('email');

            // Classe dell'allievo: '4B' o 'IFTS' (vuota per il prof).
            $table->string('classe', 10)->nullable()->after('google_id');

            // Ruolo: 'studente', 'subadmin' o 'admin' (il prof).
            $table->string('role', 20)->default('studente')->after('classe');

            // Permessi del subadmin scelti dal prof, es. ["gestire_visori"].
            $table->json('permissions')->nullable()->after('role');

            // Quando l'allievo è stato bloccato (prestito in ritardo). Vuoto = non bloccato.
            $table->timestamp('blocked_at')->nullable()->after('permissions');

            // Chi entra con Google non ha password: la password serve solo agli utenti di prova.
            $table->string('password')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['google_id']);
            $table->dropColumn(['google_id', 'classe', 'role', 'permissions', 'blocked_at']);
        });
    }
};
