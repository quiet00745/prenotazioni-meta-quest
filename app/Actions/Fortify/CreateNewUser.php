<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

/**
 * Registrazione con email e password (in alternativa ad "Accedi con Google").
 * Valgono le stesse regole della richiesta di accesso con Google:
 *  - solo email della scuola (@donboscosandona.it);
 *  - l'allievo sceglie la sua classe (4B o IFTS);
 *  - l'account nasce "in attesa": finché il prof non lo accetta si vede solo la pagina di attesa.
 */
class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        $domain = config('quest.school_domain');

        Validator::make($input, [
            ...$this->profileRules(),
            'email' => [...$this->emailRules(), 'ends_with:@'.$domain],
            'classe' => ['required', Rule::in(User::CLASSI)],
            'password' => $this->passwordRules(),
        ], [
            'email.ends_with' => "Usa la tua email della scuola (@{$domain}).",
            'classe.required' => 'Scegli la tua classe.',
            'classe.in' => 'Classe non valida.',
        ])->validate();

        $email = Str::lower($input['email']);
        $isProf = in_array($email, config('quest.admin_emails'), true);

        $user = User::create([
            'name' => $input['name'],
            'email' => $email,
            'password' => $input['password'],
            'classe' => $isProf ? null : $input['classe'],
            'role' => $isProf ? 'admin' : 'studente',
            // Niente approvazione del prof (decisione del 01/12): si entra subito nell'app.
            'status' => 'approvato',
        ]);

        // Niente email di verifica: basta l'email della scuola (e sul PC della demo non c'è un server di posta).
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }
}
