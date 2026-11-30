<?php

namespace App\Http\Controllers;

use App\Models\AllowedEmail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * "Accedi con Google" (requisiti R1, R2, R3).
 *
 * 1. redirect(): manda l'utente alla pagina di login di Google.
 * 2. Google, dopo il login, rimanda a callback() con un codice.
 * 3. callback(): Socialite scambia il codice con i dati dell'account (nome, email, id).
 *    Entra solo chi ha l'email nell'elenco delle email autorizzate.
 */
class GoogleLoginController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->with(['hd' => config('services.google.hosted_domain'), 'prompt' => 'select_account'])
            ->redirect();
    }

    public function callback(): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable) {
            return $this->deny('Accesso con Google non riuscito. Riprova.');
        }

        $email = mb_strtolower($googleUser->getEmail() ?? '');

        // Il controllo vero: l'email deve essere nell'elenco (solo 4B, IFTS e prof).
        $allowed = AllowedEmail::where('email', $email)->first();
        if (! $allowed) {
            return $this->deny("L'account {$email} non è autorizzato. Quest è riservato alla 4B e all'IFTS: chiedi al prof di aggiungerti.");
        }

        // Cerca l'utente per id Google o per email; al primo accesso lo crea con classe e ruolo dell'elenco.
        $user = User::where('google_id', $googleUser->getId())->orWhere('email', $email)->first()
            ?? new User(['classe' => $allowed->classe, 'role' => $allowed->role]);

        $user->fill([
            'name' => $googleUser->getName() ?: $email,
            'email' => $email,
            'google_id' => $googleUser->getId(),
        ]);
        $user->email_verified_at ??= now();   // Google ha già verificato l'email
        $user->save();

        Auth::login($user, remember: true);
        request()->session()->regenerate();

        return redirect()->intended(route('bookings.index'));
    }

    private function deny(string $message): RedirectResponse
    {
        return redirect()->route('login')->withErrors(['google' => $message]);
    }
}
