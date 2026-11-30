<?php

namespace Database\Seeders;

use App\Models\AllowedEmail;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Utenti di prova: il prof, un subadmin e alcuni allievi di 4B e IFTS.
 * Usano il dominio finto quest.test, così non sono persone reali.
 * Password di tutti: quella di default della UserFactory (vedi README).
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            // nome, email, classe, ruolo, permessi
            ['Prof Demo', 'prof@quest.test', null, 'admin', null],
            ['Sara Bianchi', 'sara@quest.test', '4B', 'subadmin', ['approvare_prestiti', 'gestire_visori']],
            ['Luca Rossi', 'luca@quest.test', '4B', 'studente', null],
            ['Giulia Verdi', 'giulia@quest.test', '4B', 'studente', null],
            ['Marco Neri', 'marco@quest.test', '4B', 'studente', null],
            ['Elena Gallo', 'elena@quest.test', '4B', 'studente', null],
            ['Andrea Costa', 'andrea@quest.test', 'IFTS', 'studente', null],
            ['Chiara Fontana', 'chiara@quest.test', 'IFTS', 'studente', null],
            ['Davide Greco', 'davide@quest.test', 'IFTS', 'studente', null],
        ];

        foreach ($users as [$name, $email, $classe, $role, $permissions]) {
            // Ogni utente di prova è anche nell'elenco delle email autorizzate.
            AllowedEmail::create(['email' => $email, 'classe' => $classe, 'role' => $role]);

            User::factory()->create([
                'name' => $name,
                'email' => $email,
                'classe' => $classe,
                'role' => $role,
                'permissions' => $permissions,
            ]);
        }

        // Email autorizzate di chi non è ancora entrato: entreranno con "Accedi con Google".
        AllowedEmail::create(['email' => 'nuovo.allievo@quest.test', 'classe' => '4B', 'role' => 'studente']);
    }
}
