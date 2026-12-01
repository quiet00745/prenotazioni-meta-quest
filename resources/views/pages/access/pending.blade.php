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
        <x-auth-header title="Scegli la tua classe" description="Ciao {{ $user->name }}! È il tuo primo accesso: scegli la tua classe e il prof riceverà la richiesta." />

        <form wire:submit="chooseClasse" class="flex flex-col gap-4">
            <div class="grid grid-cols-2 gap-3">
                @foreach (\App\Models\User::CLASSI as $c)
                    <label class="cursor-pointer">
                        <input type="radio" wire:model="classe" value="{{ $c }}" class="peer sr-only">
                        <span class="block rounded-2xl py-4 font-display text-2xl font-black text-bone ring-2 ring-white/10 transition peer-checked:bg-lime peer-checked:text-black peer-checked:ring-lime hover:ring-white/30">{{ $c }}</span>
                    </label>
                @endforeach
            </div>
            <flux:error name="classe" />
            <flux:button type="submit" variant="primary" class="w-full">Invia richiesta</flux:button>
        </form>
    @else
        <x-auth-header title="Richiesta inviata" description="Classe {{ $user->classe }}. Il prof deve accettare la tua richiesta: riprova più tardi." />
        <div class="mx-auto size-12 animate-pulse rounded-full bg-lime/20 ring-4 ring-lime/40"></div>
        <flux:button wire:click="$refresh" variant="ghost">Controlla di nuovo</flux:button>
    @endif

    <button type="button" wire:click="logout" class="text-sm text-zinc-500 hover:underline">Esci</button>
</div>
