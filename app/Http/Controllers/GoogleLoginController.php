<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

/**
 * "Accedi con Google" (requisiti R1, R2).
 *
 * 1. redirect(): manda l'utente alla pagina di login di Google.
 * 2. Google, dopo il login, rimanda a callback() con un codice.
 * 3. callback(): Socialite scambia il codice con i dati dell'account (nome, email, id).
 *    - Solo gli account della scuola (@donboscosandona.it) possono entrare.
 *    - Al primo accesso si crea l'utente "in attesa": il prof dovrà accettarlo
 *      (il middleware EnsureUserIsApproved gli mostra la pagina di attesa).
 *    - Le email in QUEST_ADMIN_EMAILS entrano subito come admin (il prof).
 */
class GoogleLoginController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->with(['hd' => config('quest.school_domain'), 'prompt' => 'select_account'])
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

        // Il controllo vero sul dominio (il parametro "hd" di Google è solo un suggerimento).
        if (! Str::endsWith($email, '@'.config('quest.school_domain'))) {
            return $this->deny('Usa il tuo account della scuola (@'.config('quest.school_domain').'). '.$email.' non è ammesso.');
        }

        $user = User::where('google_id', $googleUser->getId())->orWhere('email', $email)->first();

        if (! $user) {
            $isProf = in_array($email, config('quest.admin_emails'), true);

            // Nuova richiesta di accesso: classe da scegliere, stato "in attesa" (il prof entra subito).
            $user = new User([
                'role' => $isProf ? 'admin' : 'studente',
                'status' => $isProf ? 'approvato' : 'in_attesa',
            ]);
        }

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
