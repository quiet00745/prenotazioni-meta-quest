<!DOCTYPE html>
{{--
    Home di Quest — nuovo design (01/12), mix delle tre home di esempio scelte dagli autori:
      - nero con lime acceso e viola, note "a pennarello", fumetto e scarabocchi, pulsanti a pillola;
      - titolo enorme e largo, etichette con il pallino che indicano il visore, pager verticale 01–05,
        scritta gigante sbiadita sullo sfondo;
      - elenco numerato dei visori (01–05) con il loro stato.
    Al posto delle foto ci sono i visori 3D. La scena del visore che si muove scorrendo è la stessa di prima
    (data-scene / data-keyframes, la anima resources/js/app.js).
--}}
@php
    use App\Models\Headset;

    $headsets = Headset::orderBy('number')->get();
    $count = fn (string $model) => $headsets->where('model', $model)->count();
    $available = $headsets->where('available', true)->count();
    $cta = auth()->check() ? route('bookings.index') : route('login');
@endphp
<html lang="it" class="dark">
<head>
    @include('partials.head', ['title' => 'Prenota un visore'])
</head>
<body class="min-h-screen overflow-x-hidden bg-black font-sans text-bone antialiased">

    {{-- Barra in alto --}}
    <header class="sticky top-0 z-50 bg-black/70 backdrop-blur-xl">
        <nav class="mx-auto flex h-16 max-w-6xl items-center justify-between px-5 text-sm">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-lg font-extrabold tracking-tight">
                <x-app-logo-icon class="size-7" /> QUEST<span class="text-lime">.</span>
            </a>
            <div class="flex items-center gap-7">
                <a href="#visori" class="hidden text-bone/70 transition hover:text-lime sm:inline">Visori</a>
                <a href="#come-funziona" class="hidden text-bone/70 transition hover:text-lime sm:inline">Come funziona</a>
                <a href="{{ $cta }}" class="rounded-full bg-grape px-5 py-2 font-semibold text-white transition hover:bg-lime hover:text-black">
                    {{ auth()->check() ? 'Prenota' : 'Accedi' }}
                </a>
            </div>
        </nav>
    </header>

    <main>
        {{-- Funzione 16: avviso del prof per tutti --}}
        <x-announcement class="mx-5 mt-4 sm:mx-auto sm:max-w-6xl" />

        {{-- SCENA 3D (schermi grandi): un solo visore "incollato" allo schermo che, scorrendo,
             parte a destra del titolo, gira, si ferma accanto ai numeri e atterra nella scheda del Quest 3. --}}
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
                <div class="sticky top-16 h-[calc(100svh-4rem)]">
                    <div class="relative mx-auto h-full max-w-6xl px-5">
                        <div data-scene-model class="absolute top-0 left-0 h-full w-1/2 origin-top-left will-change-transform" style="transform: translateX(100%)">
                            <x-headset-viewer model="quest3" scroll-from="30deg 80deg" />
                        </div>
                    </div>
                </div>
            </div>

        {{-- HERO --}}
        <section class="relative overflow-hidden px-5">
            {{-- Scritta gigante sbiadita sullo sfondo --}}
            <p class="pointer-events-none absolute -top-6 right-[-4%] font-display text-[26vw] leading-none font-black text-white/[0.035] select-none lg:text-[20rem]" aria-hidden="true">VR</p>
            {{-- Macchie di colore piatte negli angoli --}}
            <div class="pointer-events-none absolute -top-24 -left-24 size-72 rounded-full bg-grape/70 blur-2xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute bottom-10 -left-16 size-56 rounded-full bg-sky-500/40 blur-3xl" aria-hidden="true"></div>
            <div class="pointer-events-none absolute top-1/3 -right-20 size-72 rounded-full bg-orange-500/25 blur-3xl" aria-hidden="true"></div>

            <div class="relative mx-auto grid max-w-6xl items-center gap-6 pt-10 pb-10 lg:min-h-[calc(100svh-4rem)] lg:grid-cols-2 lg:gap-10 lg:py-12">
                <div class="relative text-center lg:text-left">
                    <p data-reveal class="font-marker text-2xl text-bone/90 sm:text-3xl">
                        Ciao,
                        <x-doodle type="arrow" class="inline size-10 -rotate-12 text-bone/70" />
                    </p>
                    <h1 data-reveal data-reveal-delay="1" class="relative mt-1 font-display text-[3.6rem] leading-[0.9] font-black tracking-tight text-white uppercase sm:text-8xl xl:text-[8.5rem]">
                        <span class="block font-marker text-3xl font-normal text-lime normal-case sm:text-4xl">la pausa diventa</span>
                        Quest
                        <x-doodle type="crown" class="absolute -top-2 right-24 hidden size-12 rotate-12 text-lime lg:block" />
                    </h1>
                    <x-doodle type="underline" class="mx-auto -mt-2 h-8 w-64 text-lime lg:mx-0 sm:w-80" />

                    <p data-reveal data-reveal-delay="2" class="mt-4 flex flex-wrap items-center justify-center gap-x-3 gap-y-1 text-lg font-medium text-bone/80 lg:justify-start">
                        <span>Prenota un visore</span><span class="size-1.5 rounded-full bg-lime"></span>
                        <span>Portalo a casa</span><span class="size-1.5 rounded-full bg-lime"></span>
                        <span>Proponi un'app</span>
                    </p>

                    <div data-reveal data-reveal-delay="3" class="mt-8 flex flex-wrap items-center justify-center gap-4 lg:justify-start">
                        <a href="{{ $cta }}" class="inline-flex items-center gap-3 rounded-full bg-lime px-7 py-3.5 text-base font-bold text-black shadow-[0_0_40px_-8px] shadow-lime/60 transition hover:-translate-y-0.5">
                            <svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5 3.5v13l11-6.5-11-6.5Z"/></svg>
                            Prenota ora
                        </a>
                        <a href="#visori" class="inline-flex items-center gap-2 rounded-full px-6 py-3.5 text-base font-semibold text-bone ring-2 ring-grape transition hover:bg-grape">
                            Guarda i visori
                            <svg class="size-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 14 14 6M7 6h7v7"/></svg>
                        </a>
                    </div>

                    <p class="mt-10 hidden items-center gap-3 text-sm text-bone/50 lg:flex">
                        <span class="flex h-8 w-5 justify-center rounded-full ring-2 ring-bone/40"><span class="mt-1.5 h-2 w-1 animate-bounce rounded-full bg-bone/60"></span></span>
                        Scorri: il visore ti segue
                    </p>
                </div>

                {{-- Colonna del visore: sul telefono il visore ruota sul posto, su schermi grandi arriva quello della scena.
                     Sopra: fumetto, etichette con il pallino e scarabocchi. --}}
                <div class="relative h-[24rem] sm:h-[30rem] lg:h-[38rem]">
                    <div class="h-full lg:hidden">
                        <x-headset-viewer model="quest3" scroll-from="30deg 78deg" scroll-to="390deg 68deg" />
                    </div>

                    <div class="pointer-events-none absolute top-2 right-2 z-30 rotate-6 rounded-[1.6rem] rounded-bl-md bg-grape px-5 py-3 font-marker text-lg leading-tight text-white shadow-xl sm:right-10 sm:text-xl">
                        Prenota in<br>3 tocchi!
                    </div>
                    <span class="pointer-events-none absolute top-[38%] left-0 z-30 flex items-center gap-2 rounded-xl bg-white/90 px-3.5 py-2 text-sm font-semibold text-black shadow-lg sm:left-4">
                        <span class="size-2 rounded-full bg-black"></span> Realtà mista
                    </span>
                    <span class="pointer-events-none absolute right-0 bottom-[16%] z-30 flex items-center gap-2 rounded-xl bg-white/90 px-3.5 py-2 text-sm font-semibold text-black shadow-lg sm:right-8">
                        <span class="size-2 rounded-full bg-lime ring-2 ring-black"></span> {{ $available }} pronti adesso
                    </span>
                    <x-doodle type="star" class="absolute top-[18%] left-[12%] z-30 size-8 text-yellow-300" />
                    <x-doodle type="spark" class="absolute bottom-[8%] left-[20%] z-30 size-9 text-lime" />
                    <x-doodle type="squiggle" class="absolute top-[8%] left-[40%] z-30 h-8 w-16 text-sky-400" />
                </div>
            </div>

            {{-- Pager verticale: un pallino per ogni visore (lime = disponibile), porta all'elenco --}}
            <nav class="absolute top-1/2 right-3 z-30 hidden -translate-y-1/2 flex-col items-center gap-3 xl:flex" aria-label="Visori">
                <span class="font-display text-xs text-bone/60">01</span>
                @foreach ($headsets as $headset)
                    <a href="#visore-{{ $headset->number }}" title="{{ $headset->label() }} · {{ $headset->available ? 'disponibile' : 'non disponibile' }}"
                        @class(['rounded-full transition hover:scale-125', 'size-3.5 bg-lime ring-4 ring-lime/20' => $loop->first && $headset->available, 'size-2.5 bg-lime' => ! $loop->first && $headset->available, 'size-2.5 bg-bone/25' => ! $headset->available])></a>
                @endforeach
                <span class="font-display text-xs text-bone/60">{{ sprintf('%02d', $headsets->count()) }}</span>
            </nav>
        </section>

        {{-- NUMERI: il visore della scena si ferma a sinistra e "guarda" i numeri --}}
        <section id="numeri" class="relative flex items-center px-5 py-20 lg:min-h-[calc(100svh-4rem)] lg:py-24">
            <div class="relative mx-auto grid w-full max-w-6xl items-center gap-10 rounded-[2.5rem] bg-panel p-6 ring-1 ring-white/5 sm:p-10 lg:grid-cols-2">
                <div class="relative h-[20rem] sm:h-[26rem] lg:h-[32rem]">
                    <div class="h-full lg:hidden">
                        <x-headset-viewer model="quest3" scroll-from="-140deg 82deg" scroll-to="-65deg 76deg" />
                    </div>
                </div>

                <div>
                    <h2 data-reveal class="font-display text-4xl leading-none font-extrabold tracking-tight text-white uppercase sm:text-5xl">
                        Pronti per<br>la pausa
                        <x-doodle type="squiggle" class="inline h-8 w-20 text-grape" />
                    </h2>
                    <dl class="mt-10 space-y-6">
                        @foreach ([
                            [sprintf('%02d', $headsets->count()), 'visori a scuola', 'text-white'],
                            [sprintf('%02d', $available), 'disponibili ora', 'text-lime'],
                            ['03', 'tocchi per prenotare', 'text-grape'],
                        ] as [$value, $label, $color])
                            <div data-reveal data-reveal-delay="{{ $loop->index }}" class="flex items-baseline gap-6 border-b border-white/10 pb-5">
                                <dd class="font-display text-6xl font-black tabular-nums sm:text-7xl {{ $color }}">{{ $value }}</dd>
                                <dt class="text-lg text-bone/70">{{ $label }}</dt>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </section>

        {{-- MODELLI: schede colorate; il visore della scena atterra in quella del Quest 3 --}}
        <section id="modelli" class="scroll-mt-16 px-5 py-20">
            <div class="mx-auto max-w-6xl">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <h2 data-reveal class="font-display text-4xl leading-none font-extrabold tracking-tight text-white uppercase sm:text-6xl">
                        Due modelli
                        <x-doodle type="underline" class="block h-6 w-48 text-lime" />
                    </h2>
                    <p class="max-w-sm text-bone/60">Un solo modo di prenotarli: scegli il numero scritto sull'etichetta del visore.</p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-2">
                    @foreach (['quest3' => ['Il più potente.', 'Realtà mista a colori, lenti sottili, processore di nuova generazione.', 'bg-lime', 'text-black'], 'quest2' => ['Il classico.', 'Leggero e semplice: perfetto per chi prova la realtà virtuale per la prima volta.', 'bg-grape', 'text-white']] as $model => [$tagline, $text, $bg, $ink])
                        <article data-reveal @if ($loop->index) data-reveal-delay="1" @endif class="overflow-hidden rounded-[2rem] bg-panel ring-1 ring-white/5">
                            <div class="relative h-72 {{ $bg }} sm:h-80" @if ($model === 'quest3') data-scene-target @endif>
                                <x-doodle :type="$model === 'quest3' ? 'spark' : 'star'" class="absolute top-5 left-5 size-8 {{ $ink }} opacity-60" />
                                <div @class(['h-full', 'lg:hidden' => $model === 'quest3'])>
                                    <x-headset-viewer :model="$model" :locked-orbit="$model === 'quest3' ? '-30deg 78deg' : '18deg 80deg 75%'" />
                                </div>
                            </div>
                            <div class="flex items-start justify-between gap-4 p-6">
                                <div>
                                    <h3 class="font-display text-2xl font-extrabold text-white uppercase">{{ Headset::MODELS[$model] }}</h3>
                                    <p class="mt-1 font-marker text-xl text-lime">{{ $tagline }}</p>
                                    <p class="mt-2 text-bone/60">{{ $text }}</p>
                                </div>
                                <span class="shrink-0 rounded-full px-3 py-1 text-sm font-semibold text-bone ring-1 ring-white/15">{{ $count($model) }} {{ $count($model) === 1 ? 'visore' : 'visori' }}</span>
                            </div>
                        </article>
                    @endforeach
                </div>
                <p data-unlock-hint class="mt-6 text-center font-marker text-lg text-bone/50 opacity-0 transition-opacity duration-500">Ora puoi girarli: trascina i visori!</p>
            </div>
        </section>

        </div>{{-- fine della scena 3D --}}

        {{-- I VISORI: elenco numerato 01–05 con lo stato, come i numeri sulle etichette --}}
        <section id="visori" class="scroll-mt-16 px-5 py-20">
            <div class="mx-auto grid max-w-6xl gap-10 lg:grid-cols-[1fr_1.4fr]">
                <div>
                    <h2 data-reveal class="font-display text-4xl leading-none font-extrabold tracking-tight text-white uppercase sm:text-6xl">I visori</h2>
                    <p class="mt-4 max-w-sm text-bone/60">Ognuno ha un numero sull'etichetta. Prenoti il numero, prendi quel visore.</p>
                    <x-doodle type="arrow" class="mt-6 hidden size-24 rotate-[-20deg] text-grape lg:block" />
                </div>
                <ol class="space-y-3">
                    @foreach ($headsets as $headset)
                        <li id="visore-{{ $headset->number }}" data-reveal class="flex scroll-mt-24 items-center gap-5 rounded-2xl bg-panel p-4 ring-1 ring-white/5 transition hover:ring-lime/40">
                            <span class="w-14 font-display text-3xl font-black tabular-nums {{ $headset->available ? 'text-white' : 'text-bone/30' }}">{{ sprintf('%02d', $headset->number) }}</span>
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold text-white">{{ $headset->label() }}</p>
                                <p class="text-sm text-bone/50">{{ $headset->modelName() }}</p>
                            </div>
                            @if ($headset->available)
                                <span class="flex items-center gap-2 rounded-full bg-lime/15 px-3 py-1 text-sm font-semibold text-lime"><span class="size-2 rounded-full bg-lime"></span>Disponibile</span>
                            @else
                                <span class="rounded-full bg-white/5 px-3 py-1 text-sm text-bone/50">Non disponibile{{ $headset->note ? ' · '.$headset->note : '' }}</span>
                            @endif
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>

        {{-- COME FUNZIONA: tre passi in sequenza --}}
        <section id="come-funziona" class="scroll-mt-16 px-5 py-20">
            <div class="mx-auto max-w-6xl rounded-[2.5rem] bg-panel p-6 ring-1 ring-white/5 sm:p-10">
                <h2 data-reveal class="font-display text-4xl leading-none font-extrabold tracking-tight text-white uppercase sm:text-5xl">Come funziona</h2>
                <div class="mt-10 grid gap-5 sm:grid-cols-3">
                    @foreach ([
                        ['Accedi', (\App\Http\Controllers\GoogleLoginController::enabled() ? 'Con il tuo account Google della scuola' : 'Registrati con l\'email della scuola e scegli la classe').'. Il prof accetta la richiesta una volta sola.', 'bg-lime text-black'],
                        ['Scegli', 'Il giorno, la pausa e il numero del visore libero. Vedi subito cosa è occupato.', 'bg-grape text-white'],
                        ['Gioca', 'Prendi il visore con il tuo numero. Vuoi portarlo a casa? Chiedi un prestito per una sera.', 'bg-sky-400 text-black'],
                    ] as [$title, $text, $chip])
                        <div data-reveal data-reveal-delay="{{ $loop->index }}" class="rounded-[1.75rem] bg-black/40 p-6 ring-1 ring-white/5">
                            <span class="inline-flex size-12 items-center justify-center rounded-full font-display text-lg font-black {{ $chip }}">{{ $loop->iteration }}</span>
                            <h3 class="mt-5 font-display text-2xl font-extrabold text-white uppercase">{{ $title }}</h3>
                            <p class="mt-2 text-bone/60">{{ $text }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- CHIAMATA FINALE --}}
        <section class="relative px-5 py-24">
            <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-8 sm:flex-row sm:items-center">
                <h2 class="font-marker text-5xl leading-tight text-white sm:text-6xl">
                    Pronti a<br>
                    <span class="relative inline-block px-3">
                        <span class="relative z-10 text-lime">giocare?</span>
                        <svg class="absolute -inset-x-2 -inset-y-3 h-[140%] w-[110%] text-grape" viewBox="0 0 200 80" fill="none" stroke="currentColor" stroke-width="4" aria-hidden="true"><path d="M20 40 C 20 10, 180 8, 186 36 C 192 66, 30 74, 14 46 C 8 30, 60 12, 110 12"/></svg>
                    </span>
                </h2>
                <a href="{{ $cta }}" class="inline-flex items-center gap-3 rounded-full bg-lime px-8 py-4 text-lg font-bold text-black transition hover:-translate-y-0.5">
                    <svg class="size-5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path d="M5 3.5v13l11-6.5-11-6.5Z"/></svg>
                    Prenota un visore
                </a>
            </div>
        </section>
    </main>

    <footer class="px-5 pb-10">
        <div class="mx-auto max-w-6xl space-y-2 rounded-[2rem] bg-panel p-6 text-xs text-bone/40 ring-1 ring-white/5">
            <p class="flex items-center gap-2 text-sm text-bone/70"><x-app-logo-icon class="size-5" /> Quest: progetto di Vasile Negru e Filippo Marcon, corso 9dreams.</p>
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
