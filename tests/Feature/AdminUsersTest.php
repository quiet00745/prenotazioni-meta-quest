<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Pagina admin "Utenti": richieste di accesso, ruoli, permessi e sblocco.
 */
class AdminUsersTest extends TestCase
{
    use RefreshDatabase;

    private function prof(): User
    {
        return User::factory()->create(['role' => 'admin', 'classe' => null]);
    }

    public function test_solo_prof_e_subadmin_autorizzati_vedono_la_pagina(): void
    {
        $this->actingAs(User::factory()->create(['classe' => '4B']))
            ->get(route('admin.users'))->assertForbidden();

        $this->actingAs(User::factory()->create(['classe' => '4B', 'role' => 'subadmin', 'permissions' => ['gestire_utenti']]))
            ->get(route('admin.users'))->assertOk();

        $this->actingAs($this->prof())->get(route('admin.users'))->assertOk();
    }

    public function test_il_prof_accetta_una_richiesta_correggendo_la_classe(): void
    {
        $request = User::factory()->pending()->create(['classe' => '4B']);

        Livewire::actingAs($this->prof())->test('pages::admin.users')
            ->set("classi.{$request->id}", 'IFTS')
            ->call('accept', $request->id);

        $request->refresh();
        $this->assertSame('approvato', $request->status);
        $this->assertSame('IFTS', $request->classe);
    }

    public function test_il_prof_rifiuta_una_richiesta(): void
    {
        $request = User::factory()->pending()->create(['classe' => '4B']);

        Livewire::actingAs($this->prof())->test('pages::admin.users')->call('reject', $request->id);

        $this->assertSame('rifiutato', $request->fresh()->status);
    }

    public function test_il_prof_rende_subadmin_un_allievo_con_i_permessi_scelti(): void
    {
        $student = User::factory()->create(['classe' => '4B']);

        Livewire::actingAs($this->prof())->test('pages::admin.users')
            ->call('edit', $student->id)
            ->set('role', 'subadmin')
            ->set('permissions', ['gestire_visori', 'permesso_inventato'])
            ->call('saveRole');

        $student->refresh();
        $this->assertSame('subadmin', $student->role);
        $this->assertSame(['gestire_visori'], $student->permissions);   // quello inventato viene scartato
        $this->assertTrue($student->hasPermission('gestire_visori'));
        $this->assertFalse($student->hasPermission('gestire_orari'));
    }

    public function test_solo_il_prof_sblocca_e_cambia_ruoli(): void
    {
        $blocked = User::factory()->create(['classe' => 'IFTS', 'blocked_at' => now()]);
        $subadmin = User::factory()->create(['classe' => '4B', 'role' => 'subadmin', 'permissions' => ['gestire_utenti']]);

        Livewire::actingAs($subadmin)->test('pages::admin.users')
            ->call('unblock', $blocked->id)->assertForbidden();
        $this->assertNotNull($blocked->fresh()->blocked_at);

        Livewire::actingAs($this->prof())->test('pages::admin.users')->call('unblock', $blocked->id);
        $this->assertNull($blocked->fresh()->blocked_at);
    }
}
