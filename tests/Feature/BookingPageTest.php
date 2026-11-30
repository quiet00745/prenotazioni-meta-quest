<?php

namespace Tests\Feature;

use App\Models\Headset;
use App\Models\SchoolBreak;
use App\Models\Term;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Prova la pagina "Prenota" come la usa un allievo.
 */
class BookingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_chi_non_ha_fatto_il_login_viene_mandato_al_login(): void
    {
        $this->get(route('bookings.index'))->assertRedirect(route('login'));
    }

    public function test_uno_studente_vede_la_pagina_e_prenota_dalla_griglia(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-11-30 08:00'));
        $term = Term::create(['name' => '1° trimestre', 'starts_on' => '2026-09-14', 'ends_on' => '2026-12-23']);
        $break = SchoolBreak::create([
            'term_id' => $term->id, 'classe' => '4B', 'weekday' => 1,
            'position' => 2, 'starts_at' => '10:55', 'ends_at' => '11:05',
        ]);
        $headset = Headset::create(['name' => 'Quest 1']);
        $student = User::factory()->create(['classe' => '4B']);

        $this->actingAs($student)
            ->get(route('bookings.index'))
            ->assertOk()
            ->assertSee('Prenota un visore')
            ->assertSee('10:55–11:05');

        Livewire::actingAs($student)
            ->test('pages::bookings.index')
            ->call('book', $headset->id, $break->id)
            ->assertSee('La tua prenotazione');

        $this->assertDatabaseHas('bookings', ['user_id' => $student->id, 'headset_id' => $headset->id]);
    }
}
