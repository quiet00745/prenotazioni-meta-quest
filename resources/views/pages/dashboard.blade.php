<?php

use App\Models\AppProposal;
use App\Models\Booking;
use App\Models\Headset;
use App\Models\Loan;
use App\Models\SchoolBreak;
use App\Models\Term;
use App\Models\User;
use App\Services\BookingService;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

/**
 * Dashboard: la prima pagina dopo il login. Riassume in un colpo d'occhio
 * la propria prenotazione, i visori nella prossima pausa, il prestito, le proposte
 * più votate e (solo per prof e subadmin) le cose da fare.
 * Qui si mostra soltanto: le azioni si fanno nelle pagine apposite.
 */
new #[Title('Dashboard')] class extends Component {
    private function user(): User
    {
        return Auth::user();
    }

    #[Computed]
    public function activeBooking(): ?Booking
    {
        return app(BookingService::class)->activeBookingOf($this->user());
    }

    /**
     * La prossima pausa (non ancora finita) della classe dell'utente, cercando fino a 2 settimane avanti.
     * Il prof non ha classe: per lui si usa la prima (4B).
     *
     * @return array{break: SchoolBreak, day: CarbonImmutable}|null
     */
    #[Computed]
    public function nextBreak(): ?array
    {
        $classe = $this->user()->classe ?? User::CLASSI[0];
        $day = CarbonImmutable::today();

        for ($i = 0; $i < 14; $i++, $day = $day->addDay()) {
            $term = $day->isWeekend() ? null : Term::forDate($day);
            if (! $term) {
                continue;
            }

            $break = SchoolBreak::where('term_id', $term->id)
                ->where('classe', $classe)
                ->where('weekday', $day->dayOfWeekIso)
                ->orderBy('starts_at')
                ->get()
                ->first(fn (SchoolBreak $b) => $b->endsOn($day)->isFuture());

            if ($break) {
                return ['break' => $break, 'day' => $day];
            }
        }

        return null;
    }

    /**
     * I visori con il loro stato nella prossima pausa (libero, tuo, preso, in prestito, guasto).
     *
     * @return Collection<int, array{headset: Headset, status: string}>
     */
    #[Computed]
    public function headsetsNow(): Collection
    {
        $next = $this->nextBreak;
        $service = app(BookingService::class);

        return Headset::orderBy('number')->orderBy('name')->get()
            ->map(fn (Headset $headset) => [
                'headset' => $headset,
                'status' => $next
                    ? $service->headsetStatus($headset, $next['break'], $next['day'], $this->user())
                    : ($headset->available ? 'free' : 'unavailable'),
            ]);
    }

    /**
     * Il prestito ancora aperto dell'utente (in attesa, approvato o in ritardo), se c'è.
     */
    #[Computed]
    public function openLoan(): ?Loan
    {
        return $this->user()->loans()
            ->whereIn('status', ['in_attesa', 'approvato', 'in_ritardo'])
            ->whereNull('returned_at')
            ->with('headset')
            ->latest()
            ->first();
    }

    /**
     * Le 3 proposte ancora in gioco con più voti.
     */
    #[Computed]
    public function topProposals(): Collection
    {
        return AppProposal::whereIn('status', ['in_attesa', 'approvata'])
            ->withCount('voters')
            ->orderByDesc('voters_count')
            ->limit(3)
            ->get();
    }

    /**
     * Le cose da fare per prof e subadmin: ognuna compare solo a chi ha il permesso giusto.
     *
     * @return list<array{label: string, count: int, route: string, tone: string}>
     */
    #[Computed]
    public function todo(): array
    {
        $user = $this->user();
        $items = [];

        if ($user->hasPermission('gestire_utenti')) {
            $items[] = ['label' => 'Richieste di accesso', 'count' => User::where('status', 'in_attesa')->count(), 'route' => 'admin.users', 'tone' => 'sky'];
        }
        if ($user->hasPermission('approvare_prestiti')) {
            $items[] = ['label' => 'Prestiti da approvare', 'count' => Loan::where('status', 'in_attesa')->count(), 'route' => 'admin.loans', 'tone' => 'amber'];
            $items[] = ['label' => 'Visori da riavere', 'count' => Loan::whereIn('status', ['approvato', 'in_ritardo'])->whereNull('returned_at')->count(), 'route' => 'admin.loans', 'tone' => 'red'];
        }
        if ($user->hasPermission('gestire_visori')) {
            $items[] = ['label' => 'Visori non disponibili', 'count' => Headset::where('available', false)->count(), 'route' => 'admin.headsets', 'tone' => 'zinc'];
        }

        return $items;
    }
}; ?>

@php
    $user = auth()->user();
    $hour = now()->hour;
    $greeting = $hour < 13 ? 'Buongiorno' : ($hour < 18 ? 'Buon pomeriggio' : 'Buonasera');
    $statusStyle = [
        'free' => ['Libero', 'bg-emerald-500/10 text-emerald-300 ring-emerald-500/30', 'bg-emerald-400'],
        'mine' => ['Tuo', 'bg-sky-500 text-white ring-sky-400', 'bg-white'],
        'taken' => ['Prenotato', 'bg-white/5 text-zinc-400 ring-white/10', 'bg-zinc-500'],
        'loan' => ['In prestito', 'bg-amber-500/10 text-amber-300 ring-amber-500/30', 'bg-amber-400'],
        'unavailable' => ['Non disponibile', 'bg-red-500/10 text-red-300 ring-red-500/30', 'bg-red-400'],
    ];
    $tones = [
        'sky' => 'from-sky-400 to-indigo-500',
        'amber' => 'from-amber-300 to-orange-500',
        'red' => 'from-rose-400 to-red-500',
        'zinc' => 'from-zinc-300 to-zinc-500',
    ];
    $card = 'rounded-[1.75rem] bg-zinc-900/60 p-5 ring-1 ring-white/10 backdrop-blur-xl sm:p-6';
@endphp

<div class="mx-auto w-full max-w-6xl space-y-6">
    {{-- Saluto --}}
    <header class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="space-y-1">
            <p class="text-sm font-medium tracking-wide text-sky-400 uppercase">{{ ucfirst(now()->locale('it')->isoFormat('dddd D MMMM')) }}</p>
            <h1 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">{{ $greeting }}, {{ \Illuminate\Support\Str::before($user->name, ' ') }}.</h1>
        </div>
        <flux:button variant="primary" icon="calendar-days" :href="route('bookings.index')" wire:navigate>Prenota un visore</flux:button>
    </header>

    @if ($user->isBlocked())
        <div class="rounded-[1.75rem] border border-red-500/30 bg-red-500/10 p-5 text-red-200">
            <p class="font-semibold">Il tuo account è bloccato</p>
            <p class="text-sm text-red-200/80">Un visore in prestito è tornato in ritardo. Finché il prof non ti sblocca non puoi prenotare.</p>
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- 1. Prossima prenotazione --}}
        <section class="relative overflow-hidden rounded-[1.75rem] p-6 ring-1 lg:col-span-2 {{ $this->activeBooking ? 'bg-gradient-to-br from-sky-500/25 via-indigo-500/20 to-fuchsia-500/10 ring-sky-400/30' : 'bg-zinc-900/60 ring-white/10' }}">
            <p class="text-sm font-medium text-white/60">La tua prossima prenotazione</p>
            @if ($booking = $this->activeBooking)
                @php
                    $start = $booking->startsAt();
                @endphp
                <div class="mt-3 flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-4xl font-semibold tracking-tight text-white sm:text-5xl">{{ $booking->headset->label() }}</p>
                        <p class="mt-2 text-lg text-white/80">
                            {{ $booking->date->isToday() ? 'Oggi' : ($booking->date->isTomorrow() ? 'Domani' : ucfirst($booking->date->locale('it')->isoFormat('dddd D MMMM'))) }}
                            · {{ $booking->schoolBreak->position }}ª pausa · <span class="font-mono">{{ $booking->schoolBreak->timeRange() }}</span>
                        </p>
                    </div>
                    <div class="text-left sm:text-right">
                        <p class="text-xs tracking-wide text-white/50 uppercase">{{ $start->isPast() ? 'In corso' : 'Inizia' }}</p>
                        <p class="text-2xl font-semibold text-sky-300">{{ $start->isPast() ? 'adesso' : $start->locale('it')->diffForHumans() }}</p>
                    </div>
                </div>
                <div class="mt-6">
                    <flux:button size="sm" :href="route('bookings.index')" wire:navigate>Gestisci o annulla</flux:button>
                </div>
            @else
                <p class="mt-3 text-2xl font-semibold text-white">Nessuna prenotazione.</p>
                <p class="mt-1 text-white/50">Scegli una pausa e un visore libero: bastano tre tocchi.</p>
                <div class="mt-6">
                    <flux:button size="sm" variant="primary" :href="route('bookings.index')" wire:navigate>Prenota ora</flux:button>
                </div>
            @endif
        </section>

        {{-- 3a. Prestito a casa --}}
        <section class="{{ $card }} flex flex-col">
            <p class="text-sm font-medium text-white/60">Prestito a casa</p>
            @if ($loan = $this->openLoan)
                <p class="mt-3 text-2xl font-semibold text-white">{{ $loan->headset->label() }}</p>
                <span @class([
                    'mt-2 inline-flex w-fit rounded-full px-2.5 py-1 text-xs font-medium ring-1',
                    'bg-amber-500/10 text-amber-300 ring-amber-500/30' => $loan->status === 'in_attesa',
                    'bg-emerald-500/10 text-emerald-300 ring-emerald-500/30' => $loan->status === 'approvato',
                    'bg-red-500/10 text-red-300 ring-red-500/30' => $loan->status === 'in_ritardo',
                ])>{{ \App\Models\Loan::STATUSES[$loan->status] }}</span>
                <p class="mt-3 text-sm text-white/60">
                    Ritiro {{ $loan->pickup_date->locale('it')->isoFormat('ddd D MMM') }} ·
                    da riportare {{ $loan->due_at->locale('it')->isoFormat('ddd D MMM, HH:mm') }}
                </p>
            @else
                <p class="mt-3 text-xl font-semibold text-white">Nessun prestito aperto.</p>
                <p class="mt-1 text-sm text-white/50">Vuoi provare un visore a casa per una sera?</p>
            @endif
            <div class="mt-auto pt-5">
                <flux:button size="sm" :href="route('loans.index')" wire:navigate>{{ $this->openLoan ? 'Dettagli' : 'Chiedi un prestito' }}</flux:button>
            </div>
        </section>

        {{-- 2. Visori nella prossima pausa --}}
        <section class="{{ $card }} lg:col-span-2">
            <div class="flex flex-wrap items-baseline justify-between gap-2">
                <p class="text-sm font-medium text-white/60">Visori nella prossima pausa</p>
                @if ($next = $this->nextBreak)
                    <p class="text-sm text-white/50">
                        {{ $next['day']->isToday() ? 'Oggi' : ucfirst($next['day']->locale('it')->isoFormat('dddd D MMM')) }}
                        · <span class="font-mono text-white/80">{{ $next['break']->timeRange() }}</span>
                        · {{ $next['break']->classe }}
                    </p>
                @else
                    <p class="text-sm text-white/50">Nessuna pausa nei prossimi giorni</p>
                @endif
            </div>
            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-5">
                @foreach ($this->headsetsNow as ['headset' => $headset, 'status' => $status])
                    @php
                        [$label, $style, $dot] = $statusStyle[$status] ?? $statusStyle['taken'];
                    @endphp
                    <div wire:key="h-{{ $headset->id }}" class="flex flex-col gap-2 rounded-2xl px-3 py-3 ring-1 {{ $style }}">
                        <span class="flex items-center gap-1.5 text-xs font-medium">
                            <span class="size-2 rounded-full {{ $dot }}"></span>{{ $label }}
                        </span>
                        <span class="text-base font-semibold text-white">{{ $headset->label() }}</span>
                        <span class="text-xs opacity-70">{{ $headset->modelName() }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- 3b. Proposte più votate --}}
        <section class="{{ $card }} flex flex-col">
            <p class="text-sm font-medium text-white/60">Proposte più votate</p>
            <ol class="mt-3 space-y-3">
                @forelse ($this->topProposals as $proposal)
                    <li wire:key="p-{{ $proposal->id }}" class="flex items-center gap-3">
                        <span class="flex size-8 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-sky-400 to-indigo-500 text-sm font-semibold text-white">{{ $loop->iteration }}</span>
                        <span class="min-w-0 flex-1 truncate font-medium text-white">{{ $proposal->name }}</span>
                        <span class="shrink-0 text-sm text-white/50 tabular-nums">{{ $proposal->voters_count }} {{ $proposal->voters_count === 1 ? 'voto' : 'voti' }}</span>
                    </li>
                @empty
                    <li class="text-sm text-white/50">Ancora nessuna proposta.</li>
                @endforelse
            </ol>
            <div class="mt-auto pt-5">
                <flux:button size="sm" :href="route('proposals.index')" wire:navigate>Proponi o vota</flux:button>
            </div>
        </section>
    </div>

    {{-- 4. Da fare (solo prof e subadmin con permessi) --}}
    @if (count($this->todo))
        <section class="space-y-3">
            <h2 class="text-lg font-semibold text-white">Da fare</h2>
            <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                @foreach ($this->todo as $item)
                    <a href="{{ route($item['route']) }}" wire:navigate class="group {{ $card }} transition hover:-translate-y-0.5 hover:ring-white/25">
                        <p class="bg-gradient-to-b {{ $tones[$item['tone']] }} bg-clip-text text-4xl font-semibold text-transparent tabular-nums">{{ $item['count'] }}</p>
                        <p class="mt-1 text-sm text-white/60 group-hover:text-white">{{ $item['label'] }} →</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif
</div>
