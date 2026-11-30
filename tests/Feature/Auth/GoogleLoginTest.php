<?php

namespace Tests\Feature\Auth;

use App\Models\AllowedEmail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as GoogleUser;
use Mockery;
use Tests\TestCase;

/**
 * "Accedi con Google": nei test Google non viene chiamato davvero,
 * si finge (mock) la risposta di Socialite con un account di prova.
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

        $this->get(route('google.redirect'))
            ->assertRedirectContains('accounts.google.com');
    }

    public function test_un_email_autorizzata_entra_e_prende_classe_e_ruolo_dall_elenco(): void
    {
        AllowedEmail::create(['email' => 'mario.rossi@donboscosandona.it', 'classe' => 'IFTS', 'role' => 'studente']);
        $this->fakeGoogle('Mario.Rossi@donboscosandona.it');

        $this->get(route('google.callback'))->assertRedirect(route('bookings.index'));

        $this->assertAuthenticated();
        $user = User::where('email', 'mario.rossi@donboscosandona.it')->first();
        $this->assertSame('IFTS', $user->classe);
        $this->assertSame('google-123', $user->google_id);
        $this->assertNotNull($user->email_verified_at);
    }

    public function test_un_email_non_autorizzata_non_entra(): void
    {
        $this->fakeGoogle('intruso@gmail.com');

        $this->get(route('google.callback'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('google');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'intruso@gmail.com']);
    }

    public function test_al_secondo_accesso_si_ritrova_lo_stesso_utente_senza_cambiargli_il_ruolo(): void
    {
        AllowedEmail::create(['email' => 'sara@donboscosandona.it', 'classe' => '4B', 'role' => 'studente']);
        // Nel frattempo il prof l'ha promossa a subadmin.
        User::factory()->create(['email' => 'sara@donboscosandona.it', 'classe' => '4B', 'role' => 'subadmin']);
        $this->fakeGoogle('sara@donboscosandona.it', 'google-sara');

        $this->get(route('google.callback'));

        $this->assertSame(1, User::count());
        $this->assertSame('subadmin', User::first()->role);
    }

    public function test_la_registrazione_libera_non_esiste_piu(): void
    {
        $this->assertFalse(Route::has('register'));
        $this->get('/register')->assertNotFound();
    }
}
