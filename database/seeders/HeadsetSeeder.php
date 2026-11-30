<?php

namespace Database\Seeders;

use App\Models\Headset;
use Illuminate\Database\Seeder;

/**
 * I 5 visori della scuola. Il quinto è non disponibile, per provare il caso "visore guasto".
 */
class HeadsetSeeder extends Seeder
{
    public function run(): void
    {
        foreach (range(1, 4) as $n) {
            Headset::create(['name' => "Quest {$n}"]);
        }

        Headset::create([
            'name' => 'Quest 5',
            'available' => false,
            'note' => 'Batteria da sostituire',
        ]);
    }
}
