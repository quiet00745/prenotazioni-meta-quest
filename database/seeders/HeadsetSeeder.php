<?php

namespace Database\Seeders;

use App\Models\Headset;
use Illuminate\Database\Seeder;

/**
 * I visori della scuola: 4 Meta Quest 3 e 1 Meta Quest 2.
 * Il Quest 2 è non disponibile, per provare il caso "visore guasto".
 */
class HeadsetSeeder extends Seeder
{
    public function run(): void
    {
        // Il numero è quello scritto sull'etichetta del visore: chi prenota il n° 3 prende quello.
        foreach (range(1, 4) as $n) {
            Headset::create(['number' => $n, 'name' => "Quest 3 · {$n}", 'model' => 'quest3']);
        }

        Headset::create([
            'number' => 5,
            'name' => 'Quest 2',
            'model' => 'quest2',
            'available' => false,
            'note' => 'Batteria da sostituire',
        ]);
    }
}
