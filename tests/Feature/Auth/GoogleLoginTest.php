<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Livewire\Livewire;
use Mockery;
use Tests\TestCase;

/**
 * "Accedi con Google" + richiesta di accesso al prof.
 * Nei test Google non viene chiamato davvero: si finge (mock) la risposta di Socialite.
 */
class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    private function fakeGoogle(string $email, string $id = 'google-123', string $name = 'Mario Rossi'): void
    {
        $googleUser = (new GoogleUser)->map(['id' => $id, 'name' => $name, 'email' => $email]);

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->andReturn($googleUser);
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }

    public function test_il_pulsante_manda_a_google(): void
    {
        config(['services.google.client_id' => 'test', 'services.google.client_secret' => 'test']);

        $this->get(route('google.redirect'))->assertRedirectContains('accounts.google.com');
    }

    public function test_un_account_della_scuola_entra_come_richiesta_in_attesa(): void
    {
        $this->fakeGoogle('Mario.Rossi@donboscosandona.it');

        $this->get(route('google.callback'));

        $this->assertAuthenticated();
        $user = User::where('email', 'mario.rossi@donboscosandona.it')->first();
        $this->assertSame('in_attesa', $user->status);
        $this->assertSame('studente', $user->role);
        $this->assertNull($user->classe);

        // Finché il prof non accetta, l'app lo rimanda alla pagina di attesa.
        $this->get(route('bookings.index'))->assertRedirect(route('access.pending'));
    }

    public function test_un_account_fuori_dalla_scuola_viene_rifiutato_subito(): void
    {
        $this->fakeGoogle('intruso@gmail.com');

        $this->get(route('google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'intruso@gmail.com']);
    }

    public function test_l_email_del_prof_nel_env_entra_subito_come_admin(): void
    {
        config(['quest.admin_emails' => ['prof.vero@donboscosandona.it']]);
        $this->fakeGoogle('prof.vero@donboscosandona.it');

        $this->get(route('google.callback'))->assertRedirect(route('bookings.index'));

        $user = User::where('email', 'prof.vero@donboscosandona.it')->first();
        $this->assertSame('admin', $user->role);
        $this->assertSame('approvato', $user->status);
    }

    public function test_al_secondo_accesso_si_ritrova_lo_stesso_utente_senza_cambiargli_ruolo_e_stato(): void
    {
        User::factory()->create(['email' => 'sara@donboscosandona.it', 'classe' => '4B', 'role' => 'subadmin']);
        $this->fakeGoogle('sara@donboscosandona.it', 'google-sara');

        $this->get(route('google.callback'));

        $this->assertSame(1, User::count());
        $this->assertSame('subadmin', User::first()->role);
        $this->assertSame('approvato', User::first()->status);
    }

    public function test_chi_e_in_attesa_sceglie_la_classe(): void
    {
        $user = User::factory()->pending()->create(['classe' => null]);

        Livewire::actingAs($user)->test('pages::access.pending')
            ->set('classe', 'XYZ')->call('chooseClasse')->assertHasErrors('classe')
            ->set('classe', 'IFTS')->call('chooseClasse')->assertHasNoErrors();

        $this->assertSame('IFTS', $user->fresh()->classe);
    }

    public function test_chi_e_rifiutato_non_entra_nell_app(): void
    {
        $user = User::factory()->create(['status' => 'rifiutato', 'classe' => '4B']);

        $this->actingAs($user)->get(route('bookings.index'))->assertRedirect(route('access.pending'));
        $this->actingAs($user)->get(route('access.pending'))->assertSee('Richiesta rifiutata');
    }

    public function test_la_registrazione_libera_non_esiste_piu(): void
    {
        $this->assertFalse(Route::has('register'));
        $this->get('/register')->assertNotFound();
    }
}
