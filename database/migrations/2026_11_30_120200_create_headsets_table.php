<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * I visori Meta Quest della scuola.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('headsets', function (Blueprint $table) {
            $table->id();
            $table->string('name');                         // es. "Quest 1"
            $table->boolean('available')->default(true);   // false = guasto o scarico, non prenotabile
            $table->string('note')->nullable();             // es. "batteria scarica"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('headsets');
    }
};
