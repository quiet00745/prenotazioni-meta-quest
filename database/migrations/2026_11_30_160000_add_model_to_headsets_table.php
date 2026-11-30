<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * La scuola ha due modelli di visore: 4 Meta Quest 3 e 1 Meta Quest 2 (E17, R31).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('headsets', function (Blueprint $table) {
            $table->string('model', 30)->default('quest3')->after('name');   // 'quest3' o 'quest2'
        });
    }

    public function down(): void
    {
        Schema::table('headsets', function (Blueprint $table) {
            $table->dropColumn('model');
        });
    }
};
