<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Headset;
use App\Models\Loan;
use App\Models\SchoolBreak;
use App\Models\Term;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Gestione dei visori (R21) e visori già fuori nella pagina del prestito.
 */
class AdminHeadsetsTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_visore_guasto_annulla_le_prenotazioni_future_con_un_avviso(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-11-30 08:00'));
        $term = Term::create(['name' => 'T1', 'starts_on' => '2026-09-14', 'ends_on' => '2026-12-23']);
        $break = SchoolBreak::create(['term_id' => $term->id, 'classe' => '4B', 'weekday' => 1, 'position' => 1, 'starts_at' => '10:00', 'ends_at' => '10:10']);
        $headset = Headset::create(['name' => 'Quest 3 · 1']);
        $student = User::factory()->create(['classe' => '4B']);
        $future = Booking::create(['user_id' => $student->id, 'headset_id' => $headset->id, 'break_id' => $break->id, 'date' => '2026-11-30']);
        $past = Booking::create(['user_id' => $student->id, 'headset_id' => $headset->id, 'break_id' => $break->id, 'date' => '2026-11-23']);

        Livewire::actingAs(User::factory()->create(['role' => 'admin']))->test('pages::admin.headsets')
            ->set("notes.{$headset->id}", 'batteria scarica')
            ->call('markUnavailable', $headset->id);

        $this->assertFalse($headset->fresh()->available);
        $this->assertSame('batteria scarica', $headset->fresh()->note);
        $this->assertNotNull($future->fresh()->cancelled_at);
        $this->assertSame('Visore non disponibile: batteria scarica', $future->fresh()->cancel_reason);
        $this->assertNull($past->fresh()->cancelled_at);   // lo storico non si tocca

        // L'allievo vede l'avviso nella sua pagina.
        $this->actingAs($student)->get(route('bookings.index'))->assertSee('Visore non disponibile: batteria scarica');
    }

    public function test_il_visore_torna_disponibile_e_se_ne_aggiunge_uno_nuovo(): void
    {
        $headset = Headset::create(['name' => 'Quest 2', 'model' => 'quest2', 'available' => false, 'note' => 'rotto']);

        Livewire::actingAs(User::factory()->create(['role' => 'admin']))->test('pages::admin.headsets')
            ->call('markAvailable', $headset->id)
            ->set('newName', 'Quest 2')->call('add')->assertHasErrors(['newName' => 'unique'])
            ->set('newName', 'Quest 3 · 5')->set('newModel', 'quest3')->call('add')->assertHasNoErrors();

        $this->assertTrue($headset->fresh()->available);
        $this->assertDatabaseHas('headsets', ['name' => 'Quest 3 · 5', 'model' => 'quest3']);
    }

    public function test_solo_chi_ha_il_permesso_gestisce_i_visori(): void
    {
        $this->actingAs(User::factory()->create(['classe' => '4B']))->get(route('admin.headsets'))->assertForbidden();
        $this->actingAs(User::factory()->create(['classe' => '4B', 'role' => 'subadmin', 'permissions' => ['gestire_visori']]))
            ->get(route('admin.headsets'))->assertOk();
    }

    public function test_nella_pagina_prestito_il_visore_gia_fuori_non_si_puo_scegliere(): void
    {
        $this->travelTo(CarbonImmutable::parse('2026-11-30 09:00'));
        $out = Headset::create(['name' => 'Quest 3 · 1']);
        Headset::create(['name' => 'Quest 3 · 2']);
        Loan::create(['user_id' => User::factory()->create()->id, 'headset_id' => $out->id, 'pickup_date' => '2026-11-30', 'due_at' => '2026-12-01 08:00', 'status' => 'approvato']);

        Livewire::actingAs(User::factory()->create(['classe' => '4B']))->test('pages::loans.index')
            ->assertSee('Già in prestito');
    }

    public function test_ogni_visore_ha_un_numero_unico_e_si_chiama_con_quello(): void
    {
        Headset::create(['number' => 1, 'name' => 'Quest 3 · 1']);
        Headset::create(['number' => 2, 'name' => 'Quest 3 · 2']);
        $prof = User::factory()->create(['role' => 'admin', 'classe' => null]);

        // Si propone il primo numero libero; uno già usato viene rifiutato.
        Livewire::actingAs($prof)->test('pages::admin.headsets')
            ->assertSet('newNumber', 3)
            ->assertSee('Visore 2')
            ->set('newNumber', 2)->set('newName', 'Quest 3 · 3')->call('add')->assertHasErrors(['newNumber' => 'unique'])
            ->set('newNumber', 3)->call('add')->assertHasNoErrors()
            ->assertSet('newNumber', 4);

        $this->assertSame('Visore 3', Headset::where('number', 3)->first()->label());
    }
}
