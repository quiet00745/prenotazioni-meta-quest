<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Ogni visore ha un numero scritto sull'etichetta (1, 2, 3...): chi prenota il visore n° 3
 * prende fisicamente quello con il 3. Il numero è unico.
 * I visori già presenti vengono numerati in ordine di inserimento.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('headsets', function (Blueprint $table) {
            $table->unsignedTinyInteger('number')->nullable()->unique()->after('id');
        });

        foreach (DB::table('headsets')->orderBy('id')->pluck('id') as $i => $id) {
            DB::table('headsets')->where('id', $id)->update(['number' => $i + 1]);
        }
    }

    public function down(): void
    {
        Schema::table('headsets', function (Blueprint $table) {
            $table->dropUnique(['number']);
            $table->dropColumn('number');
        });
    }
};
