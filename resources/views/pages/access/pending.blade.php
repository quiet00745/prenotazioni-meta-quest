<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Pagina per chi ha fatto la richiesta di accesso:
 * sceglie la classe e aspetta che il prof lo accetti (o vede che è stato rifiutato).
 */
new #[Layout('layouts::auth')] #[Title('Richiesta di accesso')] class extends Component {
    public string $classe = '';

    public function mount(): void
    {
        $user = Auth::user();

        if ($user->status === 'approvato') {
            $this->redirectRoute('bookings.index');

            return;
        }

        $this->classe = $user->classe ?? '';
    }

    public function chooseClasse(): void
    {
        $this->validate(
            ['classe' => ['required', 'in:'.implode(',', User::CLASSI)]],
            ['classe.required' => 'Scegli la tua classe.', 'classe.in' => 'Classe non valida.'],
        );

        $user = Auth::user();
        if ($user->status === 'in_attesa') {
            $user->update(['classe' => $this->classe]);
        }
    }

    public function logout(): void
    {
        Auth::logout();
        session()->invalidate();
        session()->regenerateToken();
        $this->redirectRoute('login');
    }
}; ?>

<div class="flex flex-col gap-6 text-center">
    @php($user = auth()->user())

    @if ($user->status === 'rifiutato')
        <x-auth-header title="Richiesta rifiutata" description="Il prof non ha accettato la tua richiesta di accesso a Quest. Se pensi sia un errore, parlane con lui." />
    @elseif (! $user->classe)
        <x-auth-header title="Ciao {{ $user->name }}!" description="Per chiedere l'accesso a Quest, scegli la tua classe. Il prof riceverà la richiesta." />

        <form wire:submit="chooseClasse" class="flex flex-col gap-4">
            <div class="grid grid-cols-2 gap-3">
                @foreach (\App\Models\User::CLASSI as $c)
                    <label class="cursor-pointer">
                        <input type="radio" wire:model="classe" value="{{ $c }}" class="peer sr-only">
                        <span class="block rounded-2xl py-4 text-lg font-semibold ring-1 ring-zinc-200 transition peer-checked:bg-zinc-900 peer-checked:text-white peer-checked:ring-zinc-900 dark:ring-zinc-700 dark:peer-checked:bg-white dark:peer-checked:text-zinc-900">{{ $c }}</span>
                    </label>
                @endforeach
            </div>
            <flux:error name="classe" />
            <flux:button type="submit" variant="primary" class="w-full">Invia richiesta</flux:button>
        </form>
    @else
        <x-auth-header title="Richiesta inviata" description="Classe {{ $user->classe }}. Il prof deve accettare la tua richiesta: riprova più tardi." />
        <div class="mx-auto size-12 animate-pulse rounded-full bg-sky-500/20 ring-4 ring-sky-500/30"></div>
        <flux:button wire:click="$refresh" variant="ghost">Controlla di nuovo</flux:button>
    @endif

    <button type="button" wire:click="logout" class="text-sm text-zinc-500 hover:underline">Esci</button>
</div>
