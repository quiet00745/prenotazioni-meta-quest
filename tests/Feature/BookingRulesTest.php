<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Headset;
use App\Models\Loan;
use App\Models\SchoolBreak;
use App\Models\Term;
use App\Models\User;
use App\Services\BookingNotAllowed;
use App\Services\BookingService;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Prova tutte le regole di prenotazione, compresi i casi limite.
 * "Oggi" è fissato a lunedì 30/11/2026 alle 8:00, così i test danno sempre lo stesso risultato.
 */
class BookingRulesTest extends TestCase
{
    use RefreshDatabase;

    private BookingService $service;

    private CarbonImmutable $monday;

    /** @var array<string, array<int, SchoolBreak>> pause del lunedì per classe e turno */
    private array $breaks = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->monday = CarbonImmutable::parse('2026-11-30');
        $this->travelTo($this->monday->setTime(8, 0));
        $this->service = new BookingService;

        $term = Term::create(['name' => '1° trimestre', 'starts_on' => '2026-09-14', 'ends_on' => '2026-12-23']);

        $slots = [
            '4B' => [['09:50', '10:00'], ['10:55', '11:05'], ['11:55', '12:05'], ['12:55', '13:05']],
            'IFTS' => [['10:00', '10:10'], ['11:00', '11:15'], ['13:00', '13:30'], ['15:00', '15:10']],
        ];
        foreach ($slots as $classe => $times) {
            foreach ($times as $i => [$start, $end]) {
                $this->breaks[$classe][$i + 1] = SchoolBreak::create([
                    'term_id' => $term->id, 'classe' => $classe, 'weekday' => 1,
                    'position' => $i + 1, 'starts_at' => $start, 'ends_at' => $end,
                ]);
            }
        }

        foreach (range(1, 3) as $n) {
            Headset::create(['name' => "Quest {$n}"]);
        }
    }

    private function student(string $classe = '4B'): User
    {
        return User::factory()->create(['classe' => $classe, 'role' => 'studente']);
    }

    private function headset(int $n): Headset
    {
        return Headset::where('name', "Quest {$n}")->first();
    }

    private function assertDenied(callable $action, string $expectedText): void
    {
        try {
            $action();
            $this->fail('La prenotazione doveva essere rifiutata.');
        } catch (BookingNotAllowed $e) {
            $this->assertStringContainsString($expectedText, $e->getMessage());
        }
    }

    public function test_uno_studente_prenota_un_visore_libero(): void
    {
        $booking = $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][2], $this->monday);

        $this->assertInstanceOf(Booking::class, $booking);
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_un_visore_gia_prenotato_nella_stessa_pausa_non_si_puo_riprenotare(): void
    {
        $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][2], $this->monday);

        $this->assertDenied(
            fn () => $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][2], $this->monday),
            'già prenotato'
        );
    }

    public function test_un_visore_non_si_puo_prenotare_in_una_pausa_sovrapposta_dell_altra_classe(): void
    {
        // 4B 10:55-11:05 e IFTS 11:00-11:15 si sovrappongono.
        $this->service->book($this->student('4B'), $this->headset(1), $this->breaks['4B'][2], $this->monday);

        $this->assertDenied(
            fn () => $this->service->book($this->student('IFTS'), $this->headset(1), $this->breaks['IFTS'][2], $this->monday),
            'già prenotato'
        );

        // Un altro visore invece è libero.
        $this->service->book($this->student('IFTS'), $this->headset(2), $this->breaks['IFTS'][2], $this->monday);
        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_una_prenotazione_annullata_libera_il_visore(): void
    {
        $student = $this->student();
        $booking = $this->service->book($student, $this->headset(1), $this->breaks['4B'][2], $this->monday);
        $this->service->cancel($student, $booking);

        $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][2], $this->monday);
        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_un_visore_non_disponibile_non_si_prenota(): void
    {
        $this->headset(1)->update(['available' => false, 'note' => 'scarico']);

        $this->assertDenied(
            fn () => $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][2], $this->monday),
            'non è disponibile'
        );
    }

    public function test_si_puo_avere_una_sola_prenotazione_attiva(): void
    {
        $student = $this->student();
        $this->service->book($student, $this->headset(1), $this->breaks['4B'][2], $this->monday);

        $this->assertDenied(
            fn () => $this->service->book($student, $this->headset(2), $this->breaks['4B'][4], $this->monday),
            'già una prenotazione attiva'
        );
        $this->assertDenied(
            fn () => $this->service->book($student, $this->headset(2), $this->breaks['4B'][1], $this->monday->addWeek()),
            'già una prenotazione attiva'
        );
    }

    public function test_dopo_la_pausa_si_salta_il_turno_successivo_ma_si_puo_prenotare_quello_dopo(): void
    {
        $student = $this->student();
        $this->service->book($student, $this->headset(1), $this->breaks['4B'][1], $this->monday); // 09:50-10:00

        // Finita la 1ª pausa (ore 10:01).
        $this->travelTo($this->monday->setTime(10, 1));

        // La 2ª pausa (10:55) è il turno subito dopo: non si può.
        $this->assertDenied(
            fn () => $this->service->book($student, $this->headset(1), $this->breaks['4B'][2], $this->monday),
            'turno precedente'
        );

        // La 3ª pausa (11:55) sì.
        $this->service->book($student, $this->headset(1), $this->breaks['4B'][3], $this->monday);
        $this->assertDatabaseCount('bookings', 2);
    }

    public function test_non_si_prenota_a_meno_di_30_minuti_dalla_pausa(): void
    {
        $this->travelTo($this->monday->setTime(10, 30)); // la 2ª pausa inizia alle 10:55

        $this->assertDenied(
            fn () => $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][2], $this->monday),
            'Troppo tardi'
        );
    }

    public function test_non_si_prenota_una_pausa_passata(): void
    {
        $this->travelTo($this->monday->setTime(12, 0));

        $this->assertDenied(
            fn () => $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][1], $this->monday),
            'già iniziata o passata'
        );
    }

    public function test_non_si_prenota_un_giorno_senza_quella_pausa_o_fuori_dal_trimestre(): void
    {
        // Le pause di test sono solo di lunedì: martedì non c'è.
        $this->assertDenied(
            fn () => $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][2], $this->monday->addDay()),
            'non c\'è nel giorno scelto'
        );

        // Lunedì 11/1/2027 è fuori dal 1° trimestre.
        $this->assertDenied(
            fn () => $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][2], CarbonImmutable::parse('2027-01-11')),
            'non c\'è nel giorno scelto'
        );
    }

    public function test_uno_studente_prenota_solo_le_pause_della_sua_classe(): void
    {
        $this->assertDenied(
            fn () => $this->service->book($this->student('4B'), $this->headset(1), $this->breaks['IFTS'][2], $this->monday),
            'della tua classe'
        );
    }

    public function test_un_utente_bloccato_non_prenota(): void
    {
        $student = $this->student();
        $student->update(['blocked_at' => now()]);

        $this->assertDenied(
            fn () => $this->service->book($student, $this->headset(1), $this->breaks['4B'][2], $this->monday),
            'bloccato'
        );
    }

    public function test_il_prof_puo_prenotare_le_pause_di_qualsiasi_classe(): void
    {
        $prof = User::factory()->create(['classe' => null, 'role' => 'admin']);

        $this->service->book($prof, $this->headset(1), $this->breaks['IFTS'][2], $this->monday);
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_un_visore_in_prestito_a_casa_non_si_prenota(): void
    {
        // Ritirato venerdì, da riportare lunedì entro le 12:00: alla pausa delle 10:55 è ancora a casa.
        Loan::create([
            'user_id' => $this->student()->id, 'headset_id' => $this->headset(1)->id,
            'pickup_date' => '2026-11-27', 'due_at' => '2026-11-30 12:00:00', 'status' => 'approvato',
        ]);

        $this->assertDenied(
            fn () => $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][2], $this->monday),
            'in prestito'
        );
    }

    public function test_annullare_e_possibile_fino_a_30_minuti_prima(): void
    {
        $student = $this->student();
        $booking = $this->service->book($student, $this->headset(1), $this->breaks['4B'][2], $this->monday); // 10:55

        $this->travelTo($this->monday->setTime(10, 30));
        $this->assertDenied(fn () => $this->service->cancel($student, $booking), 'Troppo tardi');

        $this->travelTo($this->monday->setTime(10, 20));
        $this->service->cancel($student, $booking);
        $this->assertNotNull($booking->fresh()->cancelled_at);
    }

    public function test_non_si_annulla_la_prenotazione_di_un_altro(): void
    {
        $booking = $this->service->book($this->student(), $this->headset(1), $this->breaks['4B'][2], $this->monday);

        $this->assertDenied(fn () => $this->service->cancel($this->student(), $booking), 'solo le tue');
    }
}
