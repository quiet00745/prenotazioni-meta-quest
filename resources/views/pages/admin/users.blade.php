<?php

use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Admin: gestione degli utenti.
 *  - Richieste di accesso: accetta (eventualmente correggendo la classe) o rifiuta.
 *    Può farlo il prof o un subadmin con il permesso "gestire_utenti".
 *  - Solo il prof: rendere un allievo subadmin e scegliere i suoi permessi (R17),
 *    sbloccare chi è stato bloccato per un prestito in ritardo (R30),
 *    eliminare il profilo di un allievo o di un subadmin (R40).
 */
new #[Title('Utenti')] class extends Component {
    /** Classe scelta per ogni richiesta, modificabile prima di accettare: [user_id => classe]. */
    public array $classi = [];

    /** Utente di cui il prof sta modificando ruolo e permessi. */
    public ?int $editingId = null;

    public string $role = 'studente';

    public array $permissions = [];

    public function mount(): void
    {
        foreach ($this->requests->merge($this->rejected) as $request) {
            $this->classi[$request->id] = $request->classe ?? User::CLASSI[0];
        }
    }

    private function me(): User
    {
        return Auth::user();
    }

    #[Computed]
    public function requests(): Collection
    {
        return User::where('status', 'in_attesa')->orderBy('created_at')->get();
    }

    #[Computed]
    public function approved(): Collection
    {
        return User::where('status', 'approvato')->orderBy('classe')->orderBy('name')->get();
    }

    #[Computed]
    public function rejected(): Collection
    {
        return User::where('status', 'rifiutato')->orderBy('name')->get();
    }

    public function accept(int $id): void
    {
        $user = User::findOrFail($id);
        $classe = $this->classi[$id] ?? $user->classe;

        if (! in_array($classe, User::CLASSI, true)) {
            Flux::toast(variant: 'danger', text: 'Scegli la classe prima di accettare.');

            return;
        }

        $user->update(['status' => 'approvato', 'classe' => $classe]);
        Flux::toast(variant: 'success', text: "{$user->name} può usare Quest ({$classe}).");
    }

    public function reject(int $id): void
    {
        $user = User::findOrFail($id);
        if ($user->isAdmin() || $user->is($this->me())) {
            return;
        }

        $user->update(['status' => 'rifiutato']);
        Flux::toast(text: "Richiesta di {$user->name} rifiutata.");
    }

    public function edit(int $id): void
    {
        $this->authorizeProf();
        $user = User::findOrFail($id);
        $this->editingId = $user->id;
        $this->role = $user->role === 'subadmin' ? 'subadmin' : 'studente';
        $this->permissions = $user->permissions ?? [];
    }

    public function saveRole(): void
    {
        $this->authorizeProf();
        $user = User::findOrFail($this->editingId);
        if ($user->isAdmin()) {
            return;
        }

        $permissions = array_values(array_intersect($this->permissions, array_keys(User::PERMISSIONS)));
        $user->update([
            'role' => $this->role === 'subadmin' ? 'subadmin' : 'studente',
            'permissions' => $this->role === 'subadmin' ? $permissions : null,
        ]);

        Flux::toast(variant: 'success', text: "Ruolo di {$user->name} aggiornato.");
        $this->reset('editingId', 'role', 'permissions');
    }

    public function unblock(int $id): void
    {
        $this->authorizeProf();
        $user = User::findOrFail($id);
        $user->update(['blocked_at' => null]);
        Flux::toast(variant: 'success', text: "{$user->name} è stato sbloccato.");
    }

    /**
     * Elimina il profilo di un allievo o di un subadmin (solo il prof).
     * Con il profilo il database cancella anche prenotazioni, prestiti, proposte e voti (cascadeOnDelete).
     */
    public function deleteUser(int $id): void
    {
        $this->authorizeProf();
        $user = User::findOrFail($id);

        if ($user->isAdmin() || $user->is($this->me())) {
            Flux::toast(variant: 'danger', text: 'Gli amministratori non si possono eliminare da qui.');

            return;
        }

        // Chi ha ancora un visore a casa non si elimina: si perderebbe traccia di chi lo ha.
        $visoreFuori = $user->loans()->whereIn('status', ['approvato', 'in_ritardo'])->whereNull('returned_at')->exists();
        if ($visoreFuori) {
            Flux::toast(variant: 'danger', heading: 'Non si può eliminare', text: "{$user->name} ha ancora un visore a casa: segna prima la riconsegna in Prestiti.");

            return;
        }

        $name = $user->name;
        $user->delete();
        unset($this->classi[$id]);
        $this->reset('editingId');
        Flux::toast(variant: 'success', text: "Profilo di {$name} eliminato.");
    }

    private function authorizeProf(): void
    {
        abort_unless($this->me()->isAdmin(), 403, 'Solo il prof può farlo.');
    }
}; ?>

<div class="mx-auto w-full max-w-4xl space-y-8">
    <header class="space-y-1">
        <p class="text-sm font-medium tracking-wide text-sky-600 uppercase dark:text-sky-400">Amministrazione</p>
        <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 sm:text-4xl dark:text-white">Utenti</h1>
        <p class="text-zinc-500 dark:text-zinc-400">Accetta o rifiuta chi chiede di usare Quest.</p>
    </header>

    {{-- Richieste in attesa --}}
    <section class="space-y-3">
        <h2 class="flex items-center gap-2 text-lg font-semibold text-zinc-900 dark:text-white">
            Richieste di accesso
            @if ($this->requests->isNotEmpty())
                <span class="rounded-full bg-sky-500 px-2 py-0.5 text-xs font-semibold text-white">{{ $this->requests->count() }}</span>
            @endif
        </h2>

        @forelse ($this->requests as $request)
            <div wire:key="req-{{ $request->id }}" class="flex flex-col gap-4 rounded-[1.75rem] bg-white p-5 ring-1 ring-zinc-200 sm:flex-row sm:items-center sm:justify-between dark:bg-zinc-900/60 dark:backdrop-blur-xl dark:ring-white/10">
                <div>
                    <p class="font-semibold text-zinc-900 dark:text-white">{{ $request->name }}</p>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400">{{ $request->email }} · richiesta {{ $request->created_at->locale('it')->diffForHumans() }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <select wire:model="classi.{{ $request->id }}" class="rounded-full border-0 bg-zinc-100 px-3 py-1.5 text-sm font-medium dark:bg-zinc-800 dark:text-white">
                        @foreach (\App\Models\User::CLASSI as $c)
                            <option value="{{ $c }}">{{ $c }}</option>
                        @endforeach
                    </select>
                    <flux:button size="sm" variant="primary" wire:click="accept({{ $request->id }})">Accetta</flux:button>
                    <flux:button size="sm" variant="danger" wire:click="reject({{ $request->id }})" wire:confirm="Rifiutare la richiesta di {{ $request->name }}?">Rifiuta</flux:button>
                </div>
            </div>
        @empty
            <p class="rounded-[1.75rem] border border-dashed border-zinc-300 p-6 text-center text-zinc-500 dark:border-zinc-700">Nessuna richiesta in attesa.</p>
        @endforelse
    </section>

    {{-- Utenti attivi --}}
    <section class="space-y-3">
        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Utenti attivi</h2>
        <div class="divide-y divide-zinc-200 overflow-hidden rounded-[1.75rem] bg-white ring-1 ring-zinc-200 dark:divide-zinc-800 dark:bg-zinc-900/60 dark:backdrop-blur-xl dark:ring-white/10">
            @foreach ($this->approved as $user)
                <div wire:key="u-{{ $user->id }}" class="px-5 py-4">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-medium text-zinc-900 dark:text-white">
                                {{ $user->name }}
                                <span class="ml-1 text-sm font-normal text-zinc-500">{{ $user->classe ?? '' }}</span>
                            </p>
                            <div class="mt-1 flex flex-wrap gap-1.5">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs font-medium',
                                    'bg-indigo-100 text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300' => $user->role === 'admin',
                                    'bg-sky-100 text-sky-700 dark:bg-sky-500/15 dark:text-sky-300' => $user->role === 'subadmin',
                                    'bg-zinc-100 text-zinc-600 dark:bg-zinc-800 dark:text-zinc-400' => $user->role === 'studente',
                                ])>{{ \App\Models\User::ROLES[$user->role] ?? $user->role }}</span>
                                @if ($user->isBlocked())
                                    <span class="rounded-full bg-red-100 px-2 py-0.5 text-xs font-medium text-red-700 dark:bg-red-500/15 dark:text-red-300">Bloccato</span>
                                @endif
                            </div>
                        </div>

                        @if (auth()->user()->isAdmin() && ! $user->isAdmin())
                            <div class="flex flex-wrap gap-2">
                                @if ($user->isBlocked())
                                    <flux:button size="sm" variant="primary" wire:click="unblock({{ $user->id }})" wire:confirm="Sbloccare {{ $user->name }}?">Sblocca</flux:button>
                                @endif
                                <flux:button size="sm" wire:click="edit({{ $user->id }})">Ruolo e permessi</flux:button>
                                <flux:button size="sm" variant="danger" icon="trash"
                                    wire:click="deleteUser({{ $user->id }})"
                                    wire:confirm="Eliminare il profilo di {{ $user->name }}? Verranno cancellate anche le sue prenotazioni, i prestiti e le proposte. Non si può annullare.">
                                    Elimina
                                </flux:button>
                            </div>
                        @endif
                    </div>

                    @if ($editingId === $user->id)
                        <form wire:submit="saveRole" class="mt-4 space-y-3 rounded-2xl bg-zinc-50 p-4 dark:bg-zinc-800/60">
                            <div class="flex gap-4 text-sm">
                                <label class="flex items-center gap-2"><input type="radio" wire:model.live="role" value="studente"> Studente</label>
                                <label class="flex items-center gap-2"><input type="radio" wire:model.live="role" value="subadmin"> Subadmin</label>
                            </div>
                            @if ($role === 'subadmin')
                                <div class="grid gap-2 sm:grid-cols-2">
                                    @foreach (\App\Models\User::PERMISSIONS as $key => $label)
                                        <label class="flex items-start gap-2 text-sm text-zinc-700 dark:text-zinc-300">
                                            <input type="checkbox" wire:model="permissions" value="{{ $key }}" class="mt-0.5">
                                            {{ $label }}
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                            <div class="flex gap-2">
                                <flux:button size="sm" type="submit" variant="primary">Salva</flux:button>
                                <flux:button size="sm" type="button" variant="ghost" wire:click="$set('editingId', null)">Annulla</flux:button>
                            </div>
                        </form>
                    @endif
                </div>
            @endforeach
        </div>
    </section>

    {{-- Rifiutati --}}
    @if ($this->rejected->isNotEmpty())
        <section class="space-y-3">
            <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Richieste rifiutate</h2>
            @foreach ($this->rejected as $user)
                <div wire:key="rej-{{ $user->id }}" class="flex items-center justify-between rounded-[1.75rem] bg-white px-5 py-3 ring-1 ring-zinc-200 dark:bg-zinc-900/60 dark:backdrop-blur-xl dark:ring-white/10">
                    <p class="text-zinc-700 dark:text-zinc-300">{{ $user->name }} <span class="text-sm text-zinc-500">{{ $user->email }}</span></p>
                    <div class="flex gap-2">
                        <flux:button size="sm" wire:click="accept({{ $user->id }})">Accetta comunque</flux:button>
                        @if (auth()->user()->isAdmin())
                            <flux:button size="sm" variant="danger" icon="trash"
                                wire:click="deleteUser({{ $user->id }})"
                                wire:confirm="Eliminare il profilo di {{ $user->name }}? Non si può annullare.">
                                Elimina
                            </flux:button>
                        @endif
                    </div>
                </div>
            @endforeach
        </section>
    @endif
</div>
