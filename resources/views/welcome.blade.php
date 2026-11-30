<!DOCTYPE html>
{{--
    Home di Quest: pagina "prodotto" in stile Apple (originale, non copiata) — R32, R33.
    Sfondo nero, titoli grandi, visore 3D che si ruota col dito, sezioni che compaiono allo scroll.
--}}
@php
    use App\Models\Headset;

    $headsets = Headset::all();
    $count = fn (string $model) => $headsets->where('model', $model)->count();
    $available = $headsets->where('available', true)->count();
@endphp
<html lang="it" class="dark">
<head>
    @include('partials.head', ['title' => 'Prenota un visore'])
</head>
<body class="min-h-screen bg-black font-sans text-white antialiased">

    {{-- Barra in alto, trasparente con effetto vetro --}}
    <header class="sticky top-0 z-50 border-b border-white/10 bg-black/60 backdrop-blur-xl">
        <nav class="mx-auto flex h-12 max-w-5xl items-center justify-between px-5 text-sm">
            <a href="{{ route('home') }}" class="text-base font-semibold tracking-tight">Quest</a>
            <div class="flex items-center gap-6 text-white/70">
                <a href="#modelli" class="hidden hover:text-white sm:inline">Visori</a>
                <a href="#come-funziona" class="hidden hover:text-white sm:inline">Come funziona</a>
                @auth
                    <a href="{{ route('bookings.index') }}" class="rounded-full bg-white px-4 py-1.5 font-medium text-black hover:bg-white/90">Prenota</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-white px-4 py-1.5 font-medium text-black hover:bg-white/90">Accedi</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        {{-- HERO --}}
        <section class="relative overflow-hidden px-5 pt-16 text-center sm:pt-24">
            {{-- Bagliore di sfondo --}}
            <div class="pointer-events-none absolute inset-x-0 top-24 mx-auto h-[28rem] max-w-3xl rounded-full bg-gradient-to-r from-sky-500/30 via-indigo-500/30 to-fuchsia-500/30 blur-3xl"></div>

            <p data-reveal class="relative text-lg font-semibold text-sky-400">Meta Quest 3 · a scuola</p>
            <h1 data-reveal data-reveal-delay="1" class="relative mx-auto mt-3 max-w-4xl text-5xl font-semibold tracking-tight sm:text-7xl md:text-8xl">
                La pausa,<br class="sm:hidden"> in un altro mondo.
            </h1>
            <p data-reveal data-reveal-delay="2" class="relative mx-auto mt-6 max-w-xl text-lg text-white/60 sm:text-xl">
                Prenota uno dei {{ $headsets->count() }} visori della scuola in tre tocchi. Niente code, niente discussioni.
            </p>
            <div data-reveal data-reveal-delay="3" class="relative mt-8 flex flex-wrap items-center justify-center gap-4">
                <a href="{{ auth()->check() ? route('bookings.index') : route('login') }}" class="rounded-full bg-sky-500 px-7 py-3 text-base font-medium text-white shadow-lg shadow-sky-500/30 transition hover:bg-sky-400">
                    Prenota ora
                </a>
                <a href="#modelli" class="text-base font-medium text-sky-400 hover:underline">Scopri i visori ›</a>
            </div>

            {{-- Visore 3D --}}
            <div class="relative mx-auto mt-10 h-[22rem] max-w-4xl sm:h-[34rem]">
                <x-headset-viewer model="quest3" />
            </div>
            <p class="relative pb-10 text-xs text-white/40">Trascina per ruotare · Sul telefono tocca l'icona AR per vederlo nella stanza</p>
        </section>

        {{-- NUMERI --}}
        <section class="border-y border-white/10 bg-zinc-950 px-5 py-16">
            <div class="mx-auto grid max-w-5xl grid-cols-3 gap-6 text-center">
                <div data-reveal>
                    <p class="bg-gradient-to-b from-white to-white/50 bg-clip-text text-5xl font-semibold text-transparent sm:text-7xl">{{ $headsets->count() }}</p>
                    <p class="mt-2 text-sm text-white/50 sm:text-base">visori</p>
                </div>
                <div data-reveal data-reveal-delay="1">
                    <p class="bg-gradient-to-b from-emerald-300 to-emerald-500 bg-clip-text text-5xl font-semibold text-transparent sm:text-7xl">{{ $available }}</p>
                    <p class="mt-2 text-sm text-white/50 sm:text-base">disponibili ora</p>
                </div>
                <div data-reveal data-reveal-delay="2">
                    <p class="bg-gradient-to-b from-sky-300 to-indigo-500 bg-clip-text text-5xl font-semibold text-transparent sm:text-7xl">3</p>
                    <p class="mt-2 text-sm text-white/50 sm:text-base">tocchi per prenotare</p>
                </div>
            </div>
        </section>

        {{-- MODELLI --}}
        <section id="modelli" class="scroll-mt-12 px-5 py-24">
            <div class="mx-auto max-w-5xl">
                <h2 data-reveal class="text-center text-4xl font-semibold tracking-tight sm:text-6xl">Due modelli.<br><span class="text-white/50">Un solo modo di prenotarli.</span></h2>

                <div class="mt-14 grid gap-6 md:grid-cols-2">
                    @foreach (['quest3' => ['Il più potente.', 'Realtà mista a colori, lenti pancake sottili e processore di nuova generazione.'], 'quest2' => ['Il classico.', 'Leggero e semplice: perfetto per chi prova la realtà virtuale per la prima volta.']] as $model => [$tagline, $text])
                        <article data-reveal @if ($loop->index) data-reveal-delay="1" @endif class="overflow-hidden rounded-[2rem] bg-gradient-to-b from-zinc-900 to-zinc-950 ring-1 ring-white/10">
                            <div class="h-72 sm:h-80">
                                <x-headset-viewer :model="$model" :auto-rotate="true" />
                            </div>
                            <div class="p-7 pt-2">
                                <p class="text-sm font-medium text-sky-400">{{ $count($model) }} {{ $count($model) === 1 ? 'visore' : 'visori' }} a scuola</p>
                                <h3 class="mt-1 text-3xl font-semibold tracking-tight">{{ Headset::MODELS[$model] }}</h3>
                                <p class="mt-1 text-xl font-medium text-white/80">{{ $tagline }}</p>
                                <p class="mt-3 text-white/50">{{ $text }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- COME FUNZIONA --}}
        <section id="come-funziona" class="scroll-mt-12 bg-zinc-950 px-5 py-24">
            <div class="mx-auto max-w-5xl">
                <h2 data-reveal class="text-center text-4xl font-semibold tracking-tight sm:text-6xl">Come funziona.</h2>
                <div class="mt-14 grid gap-6 sm:grid-cols-3">
                    @foreach ([
                        ['1', 'Accedi', 'Con il tuo account Google della scuola. Il prof approva la richiesta una volta sola.'],
                        ['2', 'Scegli', 'Il giorno, la pausa e il visore libero. Vedi subito cosa è occupato.'],
                        ['3', 'Gioca', 'Ritira il visore nella pausa. Vuoi portarlo a casa? Chiedi un prestito per una notte.'],
                    ] as [$n, $title, $text])
                        <div data-reveal data-reveal-delay="{{ $loop->index }}" class="rounded-[2rem] bg-white/5 p-7 ring-1 ring-white/10 backdrop-blur">
                            <span class="flex size-10 items-center justify-center rounded-full bg-gradient-to-br from-sky-400 to-indigo-500 text-lg font-semibold">{{ $n }}</span>
                            <h3 class="mt-5 text-2xl font-semibold">{{ $title }}</h3>
                            <p class="mt-2 text-white/60">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CHIAMATA FINALE --}}
        <section class="px-5 py-28 text-center">
            <h2 data-reveal class="mx-auto max-w-3xl text-4xl font-semibold tracking-tight sm:text-6xl">Il prossimo intervallo<br>è già prenotabile.</h2>
            <a data-reveal data-reveal-delay="1" href="{{ auth()->check() ? route('bookings.index') : route('login') }}" class="mt-8 inline-block rounded-full bg-white px-8 py-3 text-base font-medium text-black transition hover:bg-white/90">
                Prenota un visore
            </a>
        </section>
    </main>

    <footer class="border-t border-white/10 px-5 py-8 text-xs text-white/40">
        <div class="mx-auto max-w-5xl space-y-2">
            <p>Quest · progetto di Vasile Negru e Filippo Marcon · corso 9dreams.</p>
            <p>
                Modelli 3D (CC-BY 4.0):
                <a class="underline" href="https://sketchfab.com/3d-models/meta-quest-3-65a813833dc04eeeb7d33bdca58c184c" target="_blank" rel="noopener">"Meta Quest 3" di Elin</a>,
                <a class="underline" href="https://sketchfab.com/3d-models/oculus-quest-2-c6a1c2623d224a1bbb81a38915f7e898" target="_blank" rel="noopener">"Oculus quest 2" di NosTeam</a>.
                Meta Quest è un marchio di Meta Platforms, Inc.; Quest non è affiliato a Meta.
            </p>
        </div>
    </footer>
</body>
</html>
