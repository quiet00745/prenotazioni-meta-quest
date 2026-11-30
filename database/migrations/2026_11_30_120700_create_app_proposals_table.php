<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Proposte di nuove app da acquistare per i visori, e i voti degli allievi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('app_proposals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('link')->nullable();                // link allo store Meta
            $table->decimal('price', 8, 2)->nullable();        // prezzo indicativo in euro
            $table->text('reason');                            // perché serve
            // in_attesa, approvata, acquistata, rifiutata
            $table->string('status', 20)->default('in_attesa');
            $table->timestamps();
        });

        Schema::create('proposal_votes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('app_proposal_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            // Un solo voto a testa per proposta: lo garantisce il database.
            $table->unique(['user_id', 'app_proposal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proposal_votes');
        Schema::dropIfExists('app_proposals');
    }
};
