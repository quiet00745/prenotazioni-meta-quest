<?php

use App\Models\SchoolBreak;
use App\Models\Term;
use App\Models\User;
use Flux\Flux;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Admin: le pause di un trimestre, per classe (R6, R7).
 * Per renderlo "facile" (esigenza E5):
 *  - una pausa si aggiunge a più giorni in un colpo solo;
 *  - il numero del turno (1ª, 2ª...) si calcola da solo in base all'orario;
 *  - si può copiare tutto l'orario da un altro trimestre.
 */
new #[Title('Pause del trimestre')] class extends Component {
    public Term $term;

    public string $classe = '4B';

    /** Pausa in modifica; null = nuova pausa. */
    public ?int $editingId = null;

    /** Giorni a cui aggiungere la pausa (1 = lunedì ... 6 = sabato). */
    public array $weekdays = [1, 2, 3, 4, 5];

    public string $starts_at = '';

    public string $ends_at = '';

    public ?int $copyFromTermId = null;

    public function mount(Term $term): void
    {
        $this->term = $term;
    }

    /**
     * Pause della classe scelta, raggruppate per giorno della settimana.
     */
    #[Computed]
    public function breaksByDay(): Collection
    {
        return $this->term->breaks()
            ->where('classe', $this->classe)
            ->orderBy('starts_at')
            ->get()
            ->groupBy('weekday');
    }

    #[Computed]
    public function otherTerms(): Collection
    {
        return Term::where('id', '!=', $this->term->id)->orderBy('starts_on')->get();
    }

    public function selectClasse(string $classe): void
    {
        if (in_array($classe, User::CLASSI, true)) {
            $this->classe = $classe;
            $this->resetForm();
        }
    }

    public function edit(int $id): void
    {
        $break = $this->term->breaks()->findOrFail($id);
        $this->editingId = $break->id;
        $this->weekdays = [$break->weekday];
        $this->starts_at = substr($break->starts_at, 0, 5);
        $this->ends_at = substr($break->ends_at, 0, 5);
    }

    public function resetForm(): void
    {
        $this->reset('editingId', 'starts_at', 'ends_at');
        $this->weekdays = [1, 2, 3, 4, 5];
        $this->resetValidation();
    }

    public function save(): void
    {
        $this->validate([
            'weekdays' => ['required', 'array', 'min:1'],
            'weekdays.*' => ['integer', 'between:1,6'],
            'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'],
        ], [
            'weekdays.required' => 'Scegli almeno un giorno.',
            'starts_at.required' => 'Scegli l\'ora di inizio.',
            'ends_at.required' => 'Scegli l\'ora di fine.',
            'ends_at.after' => 'La fine deve essere dopo l\'inizio.',
            '*.date_format' => 'Ora non valida.',
        ]);

        // Nella stessa classe e nello stesso giorno due pause non possono sovrapporsi.
        foreach ($this->weekdays as $weekday) {
            $clash = $this->term->breaks()
                ->where('classe', $this->classe)
                ->where('weekday', $weekday)
                ->where('id', '!=', $this->editingId)
                ->where('starts_at', '<', $this->ends_at)
                ->where('ends_at', '>', $this->starts_at)
                ->first();
            if ($clash) {
                $this->addError('starts_at', SchoolBreak::WEEKDAYS[$weekday].': si sovrappone alla pausa '.$clash->timeRange().'.');

                return;
            }
        }

        DB::transaction(function () {
            if ($this->editingId) {
                $this->term->breaks()->findOrFail($this->editingId)
                    ->update(['starts_at' => $this->starts_at, 'ends_at' => $this->ends_at]);
            } else {
                foreach ($this->weekdays as $weekday) {
                    $this->term->breaks()->create([
                        'classe' => $this->classe,
                        'weekday' => $weekday,
                        'position' => 99,  // provvisorio: lo ricalcola renumber()
                        'starts_at' => $this->starts_at,
                        'ends_at' => $this->ends_at,
                    ]);
                }
            }

            foreach ($this->weekdays as $weekday) {
                $this->renumber($weekday);
            }
        });

        Flux::toast(variant: 'success', text: $this->editingId ? 'Pausa aggiornata.' : 'Pausa aggiunta.');
        $this->resetForm();
    }

    public function delete(int $id): void
    {
        $break = $this->term->breaks()->findOrFail($id);

        $hasFutureBookings = $break->bookings()
            ->whereNull('cancelled_at')
            ->whereDate('date', '>=', today()->toDateString())
            ->exists();
        if ($hasFutureBookings) {
            Flux::toast(variant: 'danger', heading: 'Non si può eliminare', text: 'Qualcuno ha già prenotato questa pausa.');

            return;
        }

        $weekday = $break->weekday;
        $break->delete();
        $this->renumber($weekday);
        Flux::toast(variant: 'success', text: 'Pausa eliminata.');
    }

    /**
     * Copia tutte le pause della classe da un altro trimestre (solo se qui non ce ne sono ancora).
     */
    public function copyFrom(): void
    {
        $source = Term::find($this->copyFromTermId);
        if (! $source) {
            $this->addError('copyFromTermId', 'Scegli un trimestre da cui copiare.');

            return;
        }
        if ($this->term->breaks()->where('classe', $this->classe)->exists()) {
            $this->addError('copyFromTermId', "Il trimestre ha già delle pause per la {$this->classe}: eliminale prima di copiare.");

            return;
        }

        $breaks = $source->breaks()->where('classe', $this->classe)->get();
        foreach ($breaks as $break) {
            $this->term->breaks()->create($break->only('classe', 'weekday', 'position', 'starts_at', 'ends_at'));
        }

        Flux::toast(variant: 'success', text: "Copiate {$breaks->count()} pause da «{$source->name}».");
        $this->copyFromTermId = null;
    }

    /**
     * Rinumera i turni di un giorno in ordine di orario: 1ª, 2ª, 3ª...
     * Prima li sposta su numeri alti per non violare il vincolo "unique" del database.
     */
    private function renumber(int $weekday): void
    {
        $breaks = $this->term->breaks()
            ->where('classe', $this->classe)
            ->where('weekday', $weekday)
            ->orderBy('starts_at')
            ->get();

        foreach ($breaks as $i => $break) {
            $break->update(['position' => 100 + $i]);
        }
        foreach ($breaks as $i => $break) {
            $break->update(['position' => $i + 1]);
        }
    }
}; ?>

<div class="mx-auto w-full max-w-5xl space-y-8">
    <header class="space-y-1">
        <a href="{{ route('admin.terms') }}" wire:navigate class="text-sm font-medium text-sky-600 hover:underline dark:text-sky-400">← Trimestri</a>
        <h1 class="text-3xl font-semibold tracking-tight text-zinc-900 sm:text-4xl dark:text-white">Pause · {{ $term->name }}</h1>
        <p class="text-zinc-500 dark:text-zinc-400">
            {{ $term->starts_on->locale('it')->isoFormat('D MMM') }} → {{ $term->ends_on->locale('it')->isoFormat('D MMM YYYY') }}.
            Il numero del turno si calcola da solo in base all'orario.
        </p>
    </header>

    {{-- Classe --}}
    <div class="inline-flex rounded-full bg-zinc-100 p-1 dark:bg-zinc-800">
        @foreach (\App\Models\User::CLASSI as $c)
            <button type="button" wire:click="selectClasse('{{ $c }}')" @class([
                'rounded-full px-5 py-1.5 text-sm font-medium transition',
                'bg-white text-zinc-900 shadow-sm dark:bg-zinc-700 dark:text-white' => $classe === $c,
                'text-zinc-500 hover:text-zinc-900 dark:text-zinc-400 dark:hover:text-white' => $classe !== $c,
            ])>{{ $c }}</button>
        @endforeach
    </div>

    {{-- Settimana --}}
    <section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
        @foreach (array_slice(\App\Models\SchoolBreak::WEEKDAYS, 0, 5, true) as $wd => $label)
            <div wire:key="day-{{ $wd }}" class="rounded-[1.75rem] bg-white p-4 ring-1 ring-zinc-200 dark:bg-zinc-900/60 dark:backdrop-blur-xl dark:ring-white/10">
                <p class="mb-3 font-semibold text-zinc-900 dark:text-white">{{ $label }}</p>
                <div class="space-y-2">
                    @forelse ($this->breaksByDay->get($wd, collect()) as $break)
                        <div wire:key="b-{{ $break->id }}" @class([
                            'group rounded-2xl px-3 py-2 ring-1 transition',
                            'bg-sky-50 ring-sky-300 dark:bg-sky-500/10 dark:ring-sky-500/40' => $editingId === $break->id,
                            'bg-zinc-50 ring-zinc-200 dark:bg-zinc-800/60 dark:ring-zinc-700' => $editingId !== $break->id,
                        ])>
                            <p class="text-xs text-zinc-500 dark:text-zinc-400">{{ $break->position }}ª pausa</p>
                            <p class="font-mono text-sm font-medium whitespace-nowrap text-zinc-900 dark:text-white">{{ $break->timeRange() }}</p>
                            <div class="mt-1 flex gap-3 text-xs">
                                <button type="button" wire:click="edit({{ $break->id }})" class="text-sky-600 hover:underline dark:text-sky-400">Modifica</button>
                                <button type="button" wire:click="delete({{ $break->id }})" wire:confirm="Eliminare la pausa {{ $break->timeRange() }} di {{ $label }}?" class="text-red-600 hover:underline dark:text-red-400">Elimina</button>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-400">Nessuna pausa</p>
                    @endforelse
                </div>
            </div>
        @endforeach
    </section>

    <div class="grid gap-4 lg:grid-cols-3">
        {{-- Aggiungi / modifica --}}
        <section class="rounded-[1.75rem] bg-white p-5 ring-1 ring-zinc-200 lg:col-span-2 dark:bg-zinc-900/60 dark:backdrop-blur-xl dark:ring-white/10">
            <h2 class="mb-4 text-lg font-semibold text-zinc-900 dark:text-white">
                {{ $editingId ? 'Modifica pausa' : 'Aggiungi una pausa ('.$classe.')' }}
            </h2>
            <form wire:submit="save" class="space-y-4">
                @unless ($editingId)
                    <div>
                        <p class="mb-2 text-sm font-medium text-zinc-700 dark:text-zinc-300">Giorni</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach (\App\Models\SchoolBreak::WEEKDAYS as $wd => $label)
                                <label class="cursor-pointer">
                                    <input type="checkbox" wire:model="weekdays" value="{{ $wd }}" class="peer sr-only">
                                    <span class="inline-block rounded-full px-3.5 py-1.5 text-sm font-medium ring-1 ring-zinc-200 transition peer-checked:bg-zinc-900 peer-checked:text-white peer-checked:ring-zinc-900 dark:ring-zinc-700 dark:peer-checked:bg-white dark:peer-checked:text-zinc-900">{{ mb_substr($label, 0, 3) }}</span>
                                </label>
                            @endforeach
                        </div>
                        <flux:error name="weekdays" />
                    </div>
                @endunless
                <div class="grid grid-cols-2 gap-4">
                    <flux:input wire:model="starts_at" type="time" label="Inizio" />
                    <flux:input wire:model="ends_at" type="time" label="Fine" />
                </div>
                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">{{ $editingId ? 'Salva' : 'Aggiungi' }}</flux:button>
                    @if ($editingId)
                        <flux:button type="button" variant="ghost" wire:click="resetForm">Annulla</flux:button>
                    @endif
                </div>
            </form>
        </section>

        {{-- Copia da un altro trimestre --}}
        <section class="rounded-[1.75rem] bg-white p-5 ring-1 ring-zinc-200 dark:bg-zinc-900/60 dark:backdrop-blur-xl dark:ring-white/10">
            <h2 class="mb-1 text-lg font-semibold text-zinc-900 dark:text-white">Copia orario</h2>
            <p class="mb-4 text-sm text-zinc-500 dark:text-zinc-400">Parti dall'orario di un altro trimestre e poi cambia solo quello che serve.</p>
            <form wire:submit="copyFrom" class="space-y-3">
                <flux:select wire:model="copyFromTermId" placeholder="Scegli il trimestre">
                    @foreach ($this->otherTerms as $other)
                        <flux:select.option value="{{ $other->id }}">{{ $other->name }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:error name="copyFromTermId" />
                <flux:button type="submit">Copia pause della {{ $classe }}</flux:button>
            </form>
        </section>
    </div>
</div>
