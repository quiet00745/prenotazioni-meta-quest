<?php

namespace Tests\Feature;

use App\Models\AppProposal;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Proposte di app: proposta, voto (uno a testa) e stato deciso dal prof.
 */
class ProposalsTest extends TestCase
{
    use RefreshDatabase;

    private function student(): User
    {
        return User::factory()->create(['classe' => '4B']);
    }

    public function test_un_allievo_propone_un_app_e_la_vota_in_automatico(): void
    {
        $student = $this->student();

        Livewire::actingAs($student)->test('pages::proposals.index')
            ->set('name', 'Gioco di ritmo')
            ->set('price', '24.99')
            ->set('link', 'https://www.meta.com/experiences/esempio')
            ->set('reason', 'Si gioca in pochi minuti durante la pausa.')
            ->call('propose')
            ->assertHasNoErrors()
            ->assertSee('Gioco di ritmo');

        $proposal = AppProposal::first();
        $this->assertSame('in_attesa', $proposal->status);
        $this->assertSame(1, $proposal->voters()->count());
    }

    public function test_input_non_validi_vengono_rifiutati(): void
    {
        Livewire::actingAs($this->student())->test('pages::proposals.index')
            ->set('name', '')
            ->set('price', '-5')
            ->set('link', 'non-un-link')
            ->set('reason', 'corto')
            ->call('propose')
            ->assertHasErrors(['name', 'price', 'link', 'reason']);

        $this->assertSame(0, AppProposal::count());
    }

    public function test_un_voto_a_testa_che_si_puo_togliere(): void
    {
        $proposal = AppProposal::create(['user_id' => $this->student()->id, 'name' => 'App', 'reason' => 'Motivo valido']);
        $voter = $this->student();

        $page = Livewire::actingAs($voter)->test('pages::proposals.index');
        $page->call('toggleVote', $proposal->id);
        $this->assertSame(1, $proposal->voters()->count());

        $page->call('toggleVote', $proposal->id);   // secondo tocco: toglie il voto
        $this->assertSame(0, $proposal->voters()->count());
    }

    public function test_le_proposte_chiuse_non_si_votano(): void
    {
        $proposal = AppProposal::create(['user_id' => $this->student()->id, 'name' => 'App', 'reason' => 'Motivo valido', 'status' => 'rifiutata']);

        Livewire::actingAs($this->student())->test('pages::proposals.index')->call('toggleVote', $proposal->id);

        $this->assertSame(0, $proposal->voters()->count());
    }

    public function test_solo_chi_ha_il_permesso_cambia_lo_stato(): void
    {
        $proposal = AppProposal::create(['user_id' => $this->student()->id, 'name' => 'App', 'reason' => 'Motivo valido']);

        Livewire::actingAs($this->student())->test('pages::proposals.index')
            ->call('setStatus', $proposal->id, 'acquistata')->assertForbidden();
        $this->assertSame('in_attesa', $proposal->fresh()->status);

        Livewire::actingAs(User::factory()->create(['role' => 'admin']))->test('pages::proposals.index')
            ->call('setStatus', $proposal->id, 'acquistata');
        $this->assertSame('acquistata', $proposal->fresh()->status);
    }
}
