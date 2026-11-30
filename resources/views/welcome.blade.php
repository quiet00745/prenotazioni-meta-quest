<!DOCTYPE html>
{{--
    Home di Quest: pagina "prodotto" in stile Apple (originale, non copiata) — R32, R33.
    Sfondo nero con "aurora" colorata che si muove piano, titoli grandi a gradiente,
    visore 3D che ruota mentre si scorre, sezioni che compaiono allo scroll.
--}}
@php
    use App\Models\Headset;

    $headsets = Headset::orderBy('number')->get();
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
            <a href="{{ route('home') }}" class="flex items-center gap-2 text-base font-semibold tracking-tight">
                <x-app-logo-icon class="size-6" /> Quest
            </a>
            <div class="flex items-center gap-6 text-white/70">
                <a href="#modelli" class="hidden hover:text-white sm:inline">Visori</a>
                <a href="#come-funziona" class="hidden hover:text-white sm:inline">Come funziona</a>
                @auth
                    <a href="{{ route('bookings.index') }}" class="rounded-full bg-gradient-to-r from-sky-400 via-indigo-400 to-fuchsia-400 px-4 py-1.5 font-semibold text-white shadow-md shadow-fuchsia-500/20 transition hover:brightness-110">Prenota</a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-gradient-to-r from-sky-400 via-indigo-400 to-fuchsia-400 px-4 py-1.5 font-semibold text-white shadow-md shadow-fuchsia-500/20 transition hover:brightness-110">Accedi</a>
                @endauth
            </div>
        </nav>
    </header>

    <main>
        {{-- SCENA 3D (schermi grandi): un solo visore "incollato" allo schermo che, mentre si scorre,
             parte a destra dei titoli, attraversa la pagina girando su se stesso, si ferma a sinistra
             rivolto verso i numeri e infine scende ad "atterrare" nella scheda del Meta Quest 3.
             Le tappe sono in data-keyframes e le muove resources/js/app.js:
               - "at": quando arrivarci: 0 = inizio, 1 = fine, oppure "#sezione" = quando quella sezione
                 riempie lo schermo ("plus" sposta un po' più avanti, "between" = a metà tra le tappe vicine);
               - "left": posizione orizzontale in % (il visore occupa metà schermo), oppure
                 "target": il riquadro della pagina in cui il visore deve entrare;
               - "theta"/"phi": angoli della telecamera; "scale": grandezza. --}}
        <div class="relative" data-scene
            data-keyframes='[
                {"at": 0,          "left": 50, "theta": 30,  "phi": 80, "scale": 1},
                {"between": true,  "left": 25, "theta": 120, "phi": 62, "scale": 0.75},
                {"at": "#numeri",  "left": 0,  "theta": 318, "phi": 78, "scale": 1},
                {"at": "#numeri", "plus": 0.06, "left": 0, "theta": 330, "phi": 78, "scale": 1},
                {"between": true,  "left": 12, "theta": 500, "phi": 66, "scale": 0.7},
                {"at": 1,          "target": "[data-scene-target]", "theta": 690, "phi": 78, "scale": 0.72}
            ]'>
            <div class="pointer-events-none absolute inset-0 z-20 hidden lg:block" aria-hidden="true">
                <div class="sticky top-12 h-[calc(100svh-3rem)]">
                    <div class="relative mx-auto h-full max-w-6xl px-5">
                        <div data-scene-model class="absolute top-0 left-0 h-full w-1/2 origin-top-left will-change-transform" style="transform: translateX(100%)">
                            <x-headset-viewer model="quest3" scroll-from="30deg 80deg" />
                        </div>
                    </div>
                </div>
            </div>

        {{-- HERO: testi a sinistra, a destra c'è il visore della scena (sul telefono uno suo, sotto i testi) --}}
        <section class="relative overflow-hidden px-5">
            {{-- Aurora: macchie di colore sfocate che si muovono piano (animazione in app.css) --}}
            <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                <div class="aurora-blob absolute top-[10%] right-[5%] size-[28rem] rounded-full bg-sky-500/30 blur-3xl"></div>
                <div class="aurora-blob aurora-delay-1 absolute top-[35%] right-[25%] size-[26rem] rounded-full bg-fuchsia-500/25 blur-3xl"></div>
                <div class="aurora-blob aurora-delay-2 absolute top-[50%] left-[-5%] size-[24rem] rounded-full bg-teal-400/15 blur-3xl"></div>
                <div class="aurora-blob aurora-delay-1 absolute top-[-10%] left-[30%] size-[22rem] rounded-full bg-indigo-500/25 blur-3xl"></div>
            </div>

            <div class="relative mx-auto grid max-w-6xl items-center gap-6 pt-14 pb-10 lg:min-h-[calc(100svh-3rem)] lg:grid-cols-2 lg:gap-10 lg:py-16">
                <div class="text-center lg:text-left">
                    <p data-reveal class="inline-flex items-center gap-2 rounded-full bg-white/5 px-4 py-1.5 text-sm font-semibold text-sky-300 ring-1 ring-sky-400/30 backdrop-blur">
                        <span class="size-2 animate-pulse rounded-full bg-emerald-400"></span>
                        {{ $available }} visori pronti · a scuola
                    </p>
                    <h1 data-reveal data-reveal-delay="1" class="mt-5 text-5xl font-semibold tracking-tight sm:text-7xl xl:text-8xl">
                        La pausa,<br><span class="text-aurora">in un altro mondo.</span>
                    </h1>
                    <p data-reveal data-reveal-delay="2" class="mx-auto mt-6 max-w-xl text-lg text-white/60 sm:text-xl lg:mx-0">
                        Prenota uno dei {{ $headsets->count() }} visori della scuola in tre tocchi. Niente code, niente discussioni.
                    </p>
                    <div data-reveal data-reveal-delay="3" class="mt-8 flex flex-wrap items-center justify-center gap-4 lg:justify-start">
                        <a href="{{ auth()->check() ? route('bookings.index') : route('login') }}" class="rounded-full bg-gradient-to-r from-sky-400 via-indigo-500 to-fuchsia-500 px-7 py-3 text-base font-semibold text-white shadow-lg shadow-fuchsia-500/30 transition hover:scale-[1.03] hover:shadow-fuchsia-500/50">
                            Prenota ora
                        </a>
                        <a href="#modelli" class="rounded-full px-5 py-3 text-base font-medium text-white/80 ring-1 ring-white/15 backdrop-blur transition hover:bg-white/10 hover:text-white">Scopri i visori ›</a>
                    </div>
                </div>

                {{-- Telefono e tablet: visore che ruota sul posto. Schermi grandi: spazio vuoto per il visore della scena. --}}
                <div class="relative h-[22rem] sm:h-[30rem] lg:h-[38rem]">
                    <div class="h-full lg:hidden">
                        <x-headset-viewer model="quest3" scroll-from="30deg 78deg" scroll-to="390deg 68deg" />
                    </div>
                </div>
            </div>
        </section>

        {{-- NUMERI: sezione grande, visore a sinistra che guarda verso i dati a destra --}}
        <section id="numeri" class="relative flex items-center overflow-hidden border-y border-white/10 bg-zinc-950 px-5 py-20 lg:min-h-[calc(100svh-3rem)] lg:py-28">
            <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                <div class="aurora-blob absolute top-1/4 left-[-5%] size-[30rem] rounded-full bg-indigo-500/20 blur-3xl"></div>
                <div class="aurora-blob aurora-delay-2 absolute right-[5%] bottom-0 size-[26rem] rounded-full bg-emerald-500/10 blur-3xl"></div>
            </div>

            <div class="relative mx-auto grid w-full max-w-6xl items-center gap-10 lg:grid-cols-2">
                {{-- Qui arriva il visore della scena; sul telefono ce n'è uno suo che si gira verso i numeri --}}
                <div class="relative h-[20rem] sm:h-[28rem] lg:h-[34rem]">
                    <div class="h-full lg:hidden">
                        <x-headset-viewer model="quest3" scroll-from="-140deg 82deg" scroll-to="-65deg 76deg" />
                    </div>
                </div>

                <div>
                    <h2 data-reveal class="text-center text-4xl font-semibold tracking-tight sm:text-5xl lg:text-left">
                        Pronti per<br class="hidden lg:block"> <span class="bg-gradient-to-r from-emerald-300 via-sky-300 to-indigo-300 bg-clip-text text-transparent">la prossima pausa.</span>
                    </h2>
                    <dl class="mt-10 divide-y divide-white/10">
                        <div data-reveal class="flex items-baseline justify-between gap-6 py-6">
                            <dt class="flex items-center gap-3 text-lg text-white/60 sm:text-xl"><span class="size-2.5 rounded-full bg-violet-400 shadow-[0_0_12px] shadow-violet-400"></span>visori a scuola</dt>
                            <dd class="bg-gradient-to-b from-violet-200 to-fuchsia-500 bg-clip-text text-6xl font-semibold text-transparent tabular-nums sm:text-8xl">{{ $headsets->count() }}</dd>
                        </div>
                        <div data-reveal data-reveal-delay="1" class="flex items-baseline justify-between gap-6 py-6">
                            <dt class="flex items-center gap-3 text-lg text-white/60 sm:text-xl"><span class="size-2.5 rounded-full bg-emerald-400 shadow-[0_0_12px] shadow-emerald-400"></span>disponibili ora</dt>
                            <dd class="bg-gradient-to-b from-emerald-300 to-emerald-500 bg-clip-text text-6xl font-semibold text-transparent tabular-nums sm:text-8xl">{{ $available }}</dd>
                        </div>
                        <div data-reveal data-reveal-delay="2" class="flex items-baseline justify-between gap-6 py-6">
                            <dt class="flex items-center gap-3 text-lg text-white/60 sm:text-xl"><span class="size-2.5 rounded-full bg-sky-400 shadow-[0_0_12px] shadow-sky-400"></span>tocchi per prenotare</dt>
                            <dd class="bg-gradient-to-b from-sky-300 to-indigo-500 bg-clip-text text-6xl font-semibold text-transparent tabular-nums sm:text-8xl">3</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </section>

        {{-- MODELLI: su schermo grande il visore della scena atterra nella scheda del Quest 3 --}}
        <section id="modelli" class="scroll-mt-12 px-5 py-24">
            <div class="mx-auto max-w-5xl">
                <h2 data-reveal class="text-center text-4xl font-semibold tracking-tight sm:text-6xl">Due modelli.<br><span class="text-aurora">Un solo modo di prenotarli.</span></h2>

                <div class="mt-14 grid gap-6 md:grid-cols-2">
                    @foreach (['quest3' => ['Il più potente.', 'Realtà mista a colori, lenti pancake sottili e processore di nuova generazione.'], 'quest2' => ['Il classico.', 'Leggero e semplice: perfetto per chi prova la realtà virtuale per la prima volta.']] as $model => [$tagline, $text])
                        <article data-reveal @if ($loop->index) data-reveal-delay="1" @endif @class([
                            'overflow-hidden rounded-[2rem] bg-gradient-to-b ring-1 transition duration-500 hover:shadow-2xl',
                            'from-sky-950/70 via-zinc-900 to-zinc-950 ring-sky-400/20 hover:shadow-sky-500/20' => $model === 'quest3',
                            'from-fuchsia-950/60 via-zinc-900 to-zinc-950 ring-fuchsia-400/20 hover:shadow-fuchsia-500/20' => $model === 'quest2',
                        ])>
                            {{-- I due visori si guardano: il Quest 3 verso destra, il Quest 2 verso sinistra.
                                 Si possono girare solo quando l'animazione è finita (vedi app.js). --}}
                            <div class="h-72 sm:h-80" @if ($model === 'quest3') data-scene-target @endif>
                                <div @class(['h-full', 'lg:hidden' => $model === 'quest3'])>
                                    {{-- Il Quest 2 ha i controller ai lati e verrebbe piccolo: la telecamera si avvicina (75% della distanza normale) --}}
                                    <x-headset-viewer :model="$model" :locked-orbit="$model === 'quest3' ? '-30deg 78deg' : '18deg 80deg 75%'" />
                                </div>
                            </div>
                            <div class="p-7 pt-2">
                                <p @class(['text-sm font-medium', 'text-sky-300' => $model === 'quest3', 'text-fuchsia-300' => $model === 'quest2'])>{{ $count($model) }} {{ $count($model) === 1 ? 'visore' : 'visori' }} a scuola</p>
                                <h3 class="mt-1 text-3xl font-semibold tracking-tight">{{ Headset::MODELS[$model] }}</h3>
                                <p class="mt-1 text-xl font-medium text-white/80">{{ $tagline }}</p>
                                <p class="mt-3 text-white/50">{{ $text }}</p>
                                {{-- I numeri scritti sui visori di questo modello: si prenota proprio quel numero --}}
                                <div class="mt-5 flex flex-wrap items-center gap-2">
                                    <span class="mr-1 text-xs tracking-wide text-white/40 uppercase">{{ $count($model) === 1 ? 'Numero' : 'Numeri' }}</span>
                                    @foreach ($headsets->where('model', $model) as $headset)
                                        <x-headset-number :headset="$headset" size="sm" />
                                    @endforeach
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
                {{-- Compare solo quando i visori si possono girare (animazione finita) --}}
                <p data-unlock-hint class="mt-6 text-center text-sm text-white/40 opacity-0 transition-opacity duration-500">Ora puoi girarli: trascina i visori.</p>
            </div>
        </section>

        </div>{{-- fine della scena 3D --}}

        {{-- COME FUNZIONA --}}
        <section id="come-funziona" class="scroll-mt-12 bg-zinc-950 px-5 py-24">
            <div class="mx-auto max-w-5xl">
                <h2 data-reveal class="text-center text-4xl font-semibold tracking-tight sm:text-6xl">Come funziona.</h2>
                <div class="mt-14 grid gap-6 sm:grid-cols-3">
                    @foreach ([
                        ['1', 'Accedi', 'Con il tuo account Google della scuola. Il prof approva la richiesta una volta sola.', 'from-sky-400 to-cyan-400', 'shadow-sky-500/40'],
                        ['2', 'Scegli', 'Il giorno, la pausa e il numero del visore libero. Vedi subito cosa è occupato.', 'from-indigo-400 to-violet-500', 'shadow-violet-500/40'],
                        ['3', 'Gioca', 'Prendi il visore con il tuo numero. Vuoi portarlo a casa? Chiedi un prestito per una notte.', 'from-fuchsia-400 to-pink-500', 'shadow-pink-500/40'],
                    ] as [$n, $title, $text, $gradient, $shadow])
                        <div data-reveal data-reveal-delay="{{ $loop->index }}" class="group relative overflow-hidden rounded-[2rem] bg-white/5 p-7 ring-1 ring-white/10 backdrop-blur transition hover:-translate-y-1 hover:bg-white/[0.07]">
                            {{-- Striscia colorata in alto --}}
                            <span class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r {{ $gradient }}"></span>
                            <span class="flex size-12 items-center justify-center rounded-2xl bg-gradient-to-br {{ $gradient }} text-xl font-bold shadow-lg {{ $shadow }}">{{ $n }}</span>
                            <h3 class="mt-5 text-2xl font-semibold">{{ $title }}</h3>
                            <p class="mt-2 text-white/60">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CHIAMATA FINALE --}}
        <section class="px-5 py-24">
            <div data-reveal class="glow-border relative mx-auto max-w-5xl overflow-hidden rounded-[2.5rem] bg-gradient-to-br from-sky-600/30 via-indigo-700/30 to-fuchsia-700/30 px-6 py-20 text-center ring-1 ring-white/15">
                <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                    <div class="aurora-blob absolute -top-20 -left-10 size-80 rounded-full bg-sky-400/30 blur-3xl"></div>
                    <div class="aurora-blob aurora-delay-1 absolute -right-10 -bottom-24 size-96 rounded-full bg-fuchsia-500/30 blur-3xl"></div>
                </div>
                <h2 class="relative mx-auto max-w-3xl text-4xl font-semibold tracking-tight sm:text-6xl">Il prossimo intervallo<br><span class="text-aurora">è già prenotabile.</span></h2>
                <a href="{{ auth()->check() ? route('bookings.index') : route('login') }}" class="relative mt-8 inline-block rounded-full bg-white px-8 py-3 text-base font-semibold text-zinc-900 shadow-xl shadow-fuchsia-500/30 transition hover:scale-[1.04]">
                    Prenota un visore
                </a>
            </div>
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
