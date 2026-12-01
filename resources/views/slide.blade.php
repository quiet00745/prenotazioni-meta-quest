<!DOCTYPE html>
{{--
    Slide della presentazione (mercoledì 2/12), nello stesso stile dell'app.
    Dal vivo: http://localhost:8000/slide — frecce ← → (o swipe) per cambiare slide, N per le note, F per lo schermo intero.
    PDF: stampa del browser (una slide per pagina, 16:9) → slide.pdf nella radice del repository.
--}}
@php
    use App\Models\Headset;

    $headsets = Headset::count();
    $available = Headset::where('available', true)->count();
@endphp
<html lang="it" class="dark">
<head>
    @include('partials.head', ['title' => 'Presentazione'])
    <style>
        /* Ogni slide occupa lo schermo; in stampa una pagina 16:9 ciascuna. */
        html, body { background: #000; }
        .deck { height: 100svh; overflow-y: auto; scroll-snap-type: y mandatory; }
        .slide {
            position: relative; overflow: hidden; height: 100svh; scroll-snap-align: start;
            display: flex; flex-direction: column; justify-content: center;
            padding: 6vh 8vw;
        }
        .notes { display: none; }
        body.show-notes .notes {
            display: block; position: absolute; left: 2vw; right: 2vw; bottom: 2vh;
            padding: 1rem 1.25rem; border-radius: 1rem; background: rgba(245, 245, 247, .92); color: #000;
            font-size: 1rem; line-height: 1.45; z-index: 20;
        }
        .counter { position: fixed; right: 2vw; bottom: 2vh; color: #8E8E93; font-size: .85rem; z-index: 30; font-variant-numeric: tabular-nums; }
        @page { size: 13.333in 7.5in; margin: 0; }
        @media print {
            .deck { height: auto; overflow: visible; }
            .slide { height: 7.5in; width: 13.333in; page-break-after: always; break-after: page; padding: .55in .9in; }
            .counter, .notes { display: none !important; }
            * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
            .aurora-blob, .text-aurora { animation: none !important; }
            /* Il testo con gradiente non si stampa bene: in PDF diventa lilla pieno. */
            .text-aurora { background: none !important; color: #A5B4FC !important; -webkit-text-fill-color: #A5B4FC; }
            .viewer-live { display: none !important; }
            .viewer-print { display: block !important; }
            .slide h1 { font-size: 5.4rem !important; }
            /* In stampa il browser non applica le classi "md:" (layout largo): le colonne si forzano qui. */
            .md\:grid-cols-2 { grid-template-columns: repeat(2, minmax(0, 1fr)) !important; }
            .md\:grid-cols-3 { grid-template-columns: repeat(3, minmax(0, 1fr)) !important; }
            .md\:grid-cols-\[1\.1fr_1fr\] { grid-template-columns: 1.1fr 1fr !important; }
            .md\:grid-cols-\[1fr_1\.3fr\] { grid-template-columns: 1fr 1.3fr !important; }
            .md\:h-\[60vh\] { height: 5in !important; }
        }
    </style>
</head>
<body class="font-sans text-[#F5F5F7] antialiased">
<main class="deck" id="deck">

    {{-- 1 · Titolo — Vasile --}}
    <section class="slide">
        <div class="pointer-events-none absolute inset-0">
            <div class="aurora-blob absolute -left-[10%] top-[10%] h-[70%] w-[55%] rounded-full bg-grape/50 blur-[120px]"></div>
            <div class="aurora-blob aurora-delay-1 absolute right-[-5%] top-[-10%] h-[70%] w-[50%] rounded-full bg-orange-500/20 blur-[120px]"></div>
            <div class="aurora-blob aurora-delay-2 absolute bottom-[-20%] left-[30%] h-[60%] w-[50%] rounded-full bg-sky-500/20 blur-[120px]"></div>
        </div>
        <div class="relative grid items-center gap-8 md:grid-cols-[1.1fr_1fr]">
            <div>
                <div class="mb-10 flex items-center gap-4">
                    <x-app-logo-icon class="size-14" />
                    <img src="{{ asset('images/logo-donbosco-sandona.png') }}" alt="Don Bosco San Donà" class="h-12 w-auto opacity-90">
                </div>
                <h1 class="font-display text-[clamp(3.4rem,9vw,9rem)] leading-[0.9] font-black tracking-tight uppercase">
                    <span class="block font-marker text-[clamp(1.6rem,2.8vw,2.8rem)] font-normal text-lime normal-case">la pausa, in un altro mondo</span>
                    Quest
                </h1>
                <p class="mt-8 text-[clamp(1.1rem,1.6vw,1.6rem)] text-[#8E8E93]">Vasile Negru e Filippo Marcon<br>Corso 9dreams, Don Bosco San Donà</p>
            </div>
            <div class="h-[42vh] md:h-[60vh]">
                {{-- Dal vivo il visore 3D si gira col dito; nel PDF (che non stampa il 3D) un'immagine dello stesso modello. --}}
                <div class="viewer-live h-full"><x-headset-viewer model="quest3" /></div>
                <img src="{{ asset('images/quest3-render.webp') }}" alt="Meta Quest 3" class="viewer-print hidden h-full w-full object-contain">
            </div>
        </div>
        <aside class="notes"><b>Vasile.</b> «Siamo Vasile e Filippo e vi presentiamo Quest: l'app per prenotare i visori della scuola.» Il visore si gira col dito: fatelo vedere subito.</aside>
    </section>

    {{-- 2 · Il problema — Vasile --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Il problema</p>
        <h2 class="max-w-[16ch] font-display text-[clamp(2.4rem,5.4vw,5.4rem)] leading-[1] font-extrabold tracking-tight">
            {{ $headsets }} visori. 2 classi. Pochi minuti di pausa.
        </h2>
        <ul class="mt-12 grid max-w-5xl gap-x-12 gap-y-5 text-[clamp(1.1rem,1.7vw,1.7rem)] text-[#C7C7CC] md:grid-cols-2">
            <li>Chi arriva prima prende il visore, gli altri restano a guardare.</li>
            <li>Nessuno sa se un visore è libero, scarico o già a casa di qualcuno.</li>
            <li>Gli orari delle pause cambiano a ogni trimestre.</li>
            <li>Le app da comprare si scelgono a voce, senza sapere cosa vuole la classe.</li>
        </ul>
        <aside class="notes"><b>Vasile.</b> Raccontate una pausa vera: tutti corrono, discussioni, il visore magari è scarico. Questo è il problema che risolviamo.</aside>
    </section>

    {{-- 3 · Chi abbiamo ascoltato — Vasile --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Le esigenze</p>
        <h2 class="max-w-[18ch] text-[clamp(2.2rem,4.4vw,4.4rem)] font-display font-extrabold leading-[1.05] tracking-tight">Siamo partiti da chi i visori li usa.</h2>
        <div class="mt-12 grid max-w-6xl gap-10 md:grid-cols-[1fr_1.3fr]">
            <div class="space-y-4 text-[clamp(1.05rem,1.5vw,1.5rem)] text-[#C7C7CC]">
                <p><span class="text-[#F5F5F7]">Noi due</span>, utilizzatori dei visori: esigenze raccolte e scritte.</p>
                <p><span class="text-[#F5F5F7]">Compagni e docenti</span>: contattati, non hanno risposto. Lo abbiamo scritto in ANALISI.md.</p>
            </div>
            <div class="flex items-end gap-10">
                <div><p class="font-display text-[clamp(3rem,7vw,7rem)] leading-none font-black text-lime">19</p><p class="mt-2 text-[#8E8E93]">esigenze</p></div>
                <div><p class="font-display text-[clamp(3rem,7vw,7rem)] leading-none font-black text-white">49</p><p class="mt-2 text-[#8E8E93]">requisiti</p></div>
                <p class="max-w-[22ch] pb-3 text-[clamp(1rem,1.3vw,1.3rem)] text-[#C7C7CC]">Ogni requisito è collegato alla sua esigenza e a dove si trova nell'app. Tutti realizzati.</p>
            </div>
        </div>
        <aside class="notes"><b>Vasile.</b> Siate onesti sulle fonti: è una domanda probabile. Esempi di esigenze: entrare con l'account della scuola, solo 4B e IFTS, orari che cambiano ogni trimestre, prestito a casa, proporre app. Il prof può aprire ANALISI.md.</aside>
    </section>

    {{-- 4 · La soluzione — Vasile --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">La soluzione</p>
        <h2 class="max-w-[18ch] text-[clamp(2.2rem,4.4vw,4.4rem)] font-display font-extrabold leading-[1.05] tracking-tight">Quest: tutto quello che serve, dal telefono.</h2>
        <dl class="mt-10 grid max-w-6xl gap-x-14 gap-y-7 text-[clamp(1rem,1.4vw,1.4rem)] md:grid-cols-2">
            <div><dt class="font-semibold text-[#F5F5F7]">Prenota una pausa</dt><dd class="mt-1 text-[#8E8E93]">Giorno, pausa, visore libero: tre tocchi.</dd></div>
            <div><dt class="font-semibold text-[#F5F5F7]">Portalo a casa</dt><dd class="mt-1 text-[#8E8E93]">Una sera a settimana, con l'ok del prof.</dd></div>
            <div><dt class="font-semibold text-[#F5F5F7]">Proponi un'app</dt><dd class="mt-1 text-[#8E8E93]">La classe vota, il prof decide cosa comprare.</dd></div>
            <div><dt class="font-semibold text-[#F5F5F7]">Il pannello del prof</dt><dd class="mt-1 text-[#8E8E93]">Chi entra, orari dei trimestri, visori guasti, prestiti.</dd></div>
            <div><dt class="font-semibold text-[#F5F5F7]">Adesso, in aula</dt><dd class="mt-1 text-[#8E8E93]">Sul proiettore i visori liberi e occupati, senza nomi.</dd></div>
            <div><dt class="font-semibold text-[#F5F5F7]">Visori sempre pronti</dt><dd class="mt-1 text-[#8E8E93]">Problemi segnalati, ricarica e pulizia dopo ogni uso.</dd></div>
        </dl>
        <aside class="notes"><b>Vasile</b>, poi passa la parola a Filippo: «Filippo vi fa vedere perché funziona davvero.»</aside>
    </section>

    {{-- 5 · Punti di forza — Filippo --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Perché funziona</p>
        <h2 class="max-w-[20ch] text-[clamp(2.2rem,4.4vw,4.4rem)] font-display font-extrabold leading-[1.05] tracking-tight">Le regole le controlla l'app, non le discussioni.</h2>
        <div class="mt-12 grid max-w-6xl gap-x-14 gap-y-6 text-[clamp(1rem,1.45vw,1.45rem)] text-[#C7C7CC] md:grid-cols-2">
            <p>Ogni classe vede solo i suoi giorni di scuola: l'IFTS da lunedì a mercoledì, la 4B giovedì e venerdì.</p>
            <p>Una prenotazione attiva alla volta, e dopo la pausa si salta un turno: tocca a tutti.</p>
            <p>Si prenota e si annulla fino a 30 minuti prima. Le pause passate sono chiuse.</p>
            <p>Chi non riporta il visore viene bloccato in automatico; solo il prof lo sblocca.</p>
            <p>Si entra solo con l'email della scuola: ti registri, scegli la classe e prenoti subito.</p>
            <p><span class="text-lime">134 test automatici</span> provano ogni regola e ogni caso limite.</p>
        </div>
        <aside class="notes"><b>Filippo.</b> Insistete sui casi limite: il prof li valuta. Se chiedono dove sono le regole: app/Services/BookingService.php e LoanService.php, ogni regola è un controllo con il suo messaggio in italiano.</aside>
    </section>

    {{-- 6 · Demo — Filippo --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Demo</p>
        <h2 class="text-[clamp(2.2rem,4.4vw,4.4rem)] font-display font-extrabold leading-[1.05] tracking-tight">Proviamola.</h2>
        <ol class="mt-8 max-w-5xl space-y-3 text-[clamp(1.05rem,1.55vw,1.55rem)] text-[#C7C7CC]">
            @foreach ([
                "La home: il visore 3D che gira scorrendo, {$available} visori su {$headsets} disponibili ora.",
                'Un nuovo allievo si registra, sceglie la classe ed entra subito.',
                'Luca prova a prenotare un secondo visore: l\'app glielo impedisce.',
                'Marco prenota al volo dalla dashboard, anche dal telefono.',
                'Il prof segna un visore guasto: chi l\'aveva prenotato vede l\'avviso.',
                'Davide è bloccato per un prestito in ritardo: il prof lo sblocca.',
                'Sul proiettore: la pagina Adesso si aggiorna da sola.',
            ] as $i => $step)
                <li class="flex gap-5">
                    <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-lime font-display text-base font-black text-black">{{ $i + 1 }}</span>
                    <span class="pt-1">{{ $step }}</span>
                </li>
            @endforeach
        </ol>
        <aside class="notes"><b>Filippo</b> alla tastiera, Vasile commenta. Prima della presentazione: php artisan migrate:fresh --seed e php artisan serve. Utenti: prof@quest.test, luca@, marco@, davide@ (password: password). Tempo: 4 minuti al massimo.</aside>
    </section>

    {{-- 7 · Come l'abbiamo costruita — insieme --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Come l'abbiamo costruita</p>
        <h2 class="max-w-[20ch] text-[clamp(2.2rem,4.4vw,4.4rem)] font-display font-extrabold leading-[1.05] tracking-tight">Un branch per ogni funzione, un commit per ogni passo.</h2>
        <div class="mt-12 grid max-w-6xl gap-10 text-[clamp(1rem,1.45vw,1.45rem)] md:grid-cols-3">
            <div>
                <p class="font-semibold text-[#F5F5F7]">Tecnologie</p>
                <p class="mt-2 text-[#8E8E93]">Laravel 13, Livewire, Tailwind CSS 4, SQLite, accesso con Google, modelli 3D con licenza libera.</p>
            </div>
            <div>
                <p class="font-semibold text-[#F5F5F7]">Git</p>
                <p class="mt-2 text-[#8E8E93]">Oltre 100 commit, un branch per funzione unito a main quando i test passano. Consegna: tag v1.0. .env e vendor esclusi.</p>
            </div>
            <div>
                <p class="font-semibold text-[#F5F5F7]">Claude Code</p>
                <p class="mt-2 text-[#8E8E93]">Ogni prompt è registrato in prompt.md. Le decisioni le abbiamo prese noi; i risultati li abbiamo provati nel browser e con i test.</p>
            </div>
        </div>
        <aside class="notes"><b>Insieme.</b> Aprite GitHub: grafico dei branch (Insights → Network), un commit, prompt.md. Spiegate i permessi del repository: il prof e il compagno sono collaboratori.</aside>
    </section>

    {{-- 8 · Grazie — insieme --}}
    <section class="slide">
        <div class="pointer-events-none absolute inset-0">
            <div class="aurora-blob absolute left-[20%] top-[20%] h-[60%] w-[60%] rounded-full bg-grape/40 blur-[140px]"></div>
        </div>
        <div class="relative">
            <h2 class="font-display text-[clamp(3rem,8vw,8rem)] leading-[0.95] font-black tracking-tight uppercase">Domande?</h2>
            <p class="mt-8 text-[clamp(1.1rem,1.7vw,1.7rem)] text-[#8E8E93]">github.com/quiet00745/prenotazioni-meta-quest</p>
            <p class="mt-2 text-[clamp(1.1rem,1.7vw,1.7rem)] text-[#8E8E93]">Grazie da Vasile e Filippo.</p>
        </div>
        <aside class="notes"><b>Insieme.</b> Rispondete tutti e due. Domande probabili: perché SQLite, come funziona il blocco per ritardo, cos'è un middleware, perché SchoolBreak e non Break, come si cambiano gli orari a ogni trimestre.</aside>
    </section>
</main>

<div class="counter" id="counter" aria-live="polite"></div>

<script>
    // Navigazione: frecce/spazio/PagGiù, swipe (scroll a scatti), N = note, F = schermo intero.
    const deck = document.getElementById('deck');
    const slides = [...document.querySelectorAll('.slide')];
    const counter = document.getElementById('counter');
    const current = () => Math.round(deck.scrollTop / deck.clientHeight);
    const go = (i) => slides[Math.max(0, Math.min(slides.length - 1, i))].scrollIntoView({ behavior: 'smooth' });
    const update = () => { counter.textContent = `${current() + 1} / ${slides.length}`; };

    deck.addEventListener('scroll', update, { passive: true });
    document.addEventListener('keydown', (e) => {
        if (['ArrowRight', 'ArrowDown', 'PageDown', ' '].includes(e.key)) { e.preventDefault(); go(current() + 1); }
        if (['ArrowLeft', 'ArrowUp', 'PageUp'].includes(e.key)) { e.preventDefault(); go(current() - 1); }
        if (e.key.toLowerCase() === 'n') document.body.classList.toggle('show-notes');
        if (e.key.toLowerCase() === 'f') document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen();
    });
    update();
</script>
</body>
</html>
