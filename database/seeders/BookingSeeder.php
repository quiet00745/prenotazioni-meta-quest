<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Headset;
use App\Models\SchoolBreak;
use App\Models\Term;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Database\Seeder;

/**
 * Prenotazioni di esempio calcolate a partire da oggi, così funzionano
 * qualunque giorno si lanci il seeder (anche alla presentazione).
 */
class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $next = $this->nextSchoolDay(now());          // prossimo giorno di scuola
        $past = $this->previousSchoolDay(now());      // ultimo giorno di scuola passato

        $q = fn (int $n) => Headset::where('name', "Quest 3 · {$n}")->first();
        $u = fn (string $name) => User::where('email', "{$name}@quest.test")->first();

        // Future: visori già occupati alla 2ª pausa del prossimo giorno di scuola.
        $this->book($u('luca'), $q(1), $next, '4B', 2);
        $this->book($u('giulia'), $q(2), $next, '4B', 2);
        // IFTS alla 2ª pausa (11:00-11:15) si sovrappone a 4B (10:55-11:05): Quest 1 e 2 sono già presi.
        $this->book($u('andrea'), $q(3), $next, 'IFTS', 2);

        // Passata: resta nello storico.
        $this->book($u('elena'), $q(1), $past, '4B', 1);

        // Annullata: resta nello storico con la data di annullamento.
        $this->book($u('marco'), $q(4), $next, '4B', 3, cancelled: true);
    }

    private function book(User $user, Headset $headset, CarbonInterface $date, string $classe, int $position, bool $cancelled = false): void
    {
        $term = Term::forDate($date);
        if (! $term) {
            return; // fuori dai trimestri (es. vacanze): nessuna prenotazione di esempio
        }

        $break = SchoolBreak::where('term_id', $term->id)
            ->where('classe', $classe)
            ->where('weekday', $date->dayOfWeekIso)
            ->where('position', $position)
            ->first();

        if (! $break) {
            return;
        }

        Booking::create([
            'user_id' => $user->id,
            'headset_id' => $headset->id,
            'break_id' => $break->id,
            'date' => $date->toDateString(),
            'cancelled_at' => $cancelled ? now() : null,
        ]);
    }

    // Le date dell'app sono immutabili: addDay() non cambia $day ma restituisce
    // una data nuova, per questo va sempre riassegnata ($day = $day->addDay()).
    private function nextSchoolDay(CarbonInterface $from): CarbonInterface
    {
        $day = $from->addDay()->startOfDay();
        while ($day->isWeekend()) {
            $day = $day->addDay();
        }

        return $day;
    }

    private function previousSchoolDay(CarbonInterface $from): CarbonInterface
    {
        $day = $from->subDay()->startOfDay();
        while ($day->isWeekend()) {
            $day = $day->subDay();
        }

        return $day;
    }
}
