<?php

namespace Database\Seeders;

use App\Models\Headset;
use App\Models\Loan;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Prestiti a casa di esempio: uno in attesa, uno riconsegnato, uno in ritardo
 * (con l'allievo bloccato, per provare il pulsante "Sblocca" del prof).
 */
class LoanSeeder extends Seeder
{
    public function run(): void
    {
        $prof = User::where('email', 'prof@quest.test')->first();

        // In attesa di approvazione: Chiara vuole portarlo a casa oggi.
        Loan::create([
            'user_id' => User::where('email', 'chiara@quest.test')->value('id'),
            'headset_id' => Headset::where('name', 'Quest 3 · 4')->value('id'),
            'pickup_date' => today(),
            'due_at' => today()->addWeekday()->setTime(8, 0),
            'status' => 'in_attesa',
        ]);

        // Riconsegnato in tempo la settimana scorsa.
        $pickup = today()->subWeek();
        Loan::create([
            'user_id' => User::where('email', 'giulia@quest.test')->value('id'),
            'headset_id' => Headset::where('name', 'Quest 3 · 2')->value('id'),
            'pickup_date' => $pickup,
            'due_at' => $pickup->copy()->addWeekday()->setTime(8, 0),
            'status' => 'riconsegnato',
            'approved_by' => $prof->id,
            'returned_at' => $pickup->copy()->addWeekday()->setTime(7, 50),
        ]);

        // In ritardo: Davide non l'ha riportato, quindi è bloccato.
        $pickup = today()->subWeekdays(3);
        $davide = User::where('email', 'davide@quest.test')->first();
        Loan::create([
            'user_id' => $davide->id,
            'headset_id' => Headset::where('name', 'Quest 3 · 3')->value('id'),
            'pickup_date' => $pickup,
            'due_at' => $pickup->copy()->addWeekday()->setTime(8, 0),
            'status' => 'in_ritardo',
            'approved_by' => $prof->id,
        ]);
        $davide->update(['blocked_at' => $pickup->copy()->addWeekday()->setTime(8, 0)]);
    }
}
