<!DOCTYPE html>
{{--
    Slide della presentazione (mercoledì 9/12, prorogata dal 2/12), nello stesso stile dell'app.
    Dal vivo: http://localhost:8000/slide — frecce ← → (o swipe) per cambiare slide, N per le note, F per lo schermo intero.
    PDF: stampa del browser (una slide per pagina, 16:9) → slide.pdf nella radice del repository.
--}}
@php
    use App\Models\Headset;

    $headsets = Headset::count();

    // Numeri del progetto mostrati nelle slide (aggiornati il 02/12, dopo il controllo generale).
    $tests = 146;
    $commits = 140;
    $branches = 31;
    $prompts = 110;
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
            <div class="aurora-blob aurora-delay-1 absolute right-[-5%] top-[-10%] h-[70%] w-[50%] rounded-full bg-lime/15 blur-[120px]"></div>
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
                <p class="mt-8 text-[clamp(1.1rem,1.6vw,1.6rem)] text-[#8E8E93]">Vasile Negru e Filippo Marcon<br>Associazione no profit 9dreams, Don Bosco San Donà</p>
            </div>
            <div class="h-[42vh] md:h-[60vh]">
                {{-- Dal vivo il visore 3D si gira col dito; nel PDF (che non stampa il 3D) un'immagine dello stesso modello. --}}
                <div class="viewer-live h-full"><x-headset-viewer model="quest3" /></div>
                <img src="{{ asset('images/quest3-render.webp') }}" alt="Meta Quest 3" class="viewer-print hidden h-full w-full object-contain">
            </div>
        </div>
        <aside class="notes"><b>Vasile · 30 s.</b> Presentatevi e girate il visore col dito. Testo completo nel copione (copione.pdf).</aside>
    </section>

    {{-- 2 · Il problema — Vasile --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Il problema</p>
        <h2 class="max-w-[16ch] font-display text-[clamp(2.4rem,5.4vw,5.4rem)] leading-[1] font-extrabold tracking-tight">
            {{ $headsets }} visori. 2 classi. 10 minuti di pausa.
        </h2>
        <ul class="mt-12 grid max-w-5xl gap-x-12 gap-y-5 text-[clamp(1.1rem,1.7vw,1.7rem)] text-[#C7C7CC] md:grid-cols-2">
            <li>Chi arriva prima prende il visore, gli altri restano a guardare.</li>
            <li>Nessuno sa se un visore è libero, scarico o a casa di qualcuno.</li>
            <li>Gli orari delle pause cambiano a ogni trimestre.</li>
            <li>Le app da comprare si scelgono a voce, senza sapere cosa vuole la classe.</li>
        </ul>
        <aside class="notes"><b>Vasile · 1 min.</b> Raccontate una pausa vera: corsa, discussioni, visore scarico.</aside>
    </section>

    {{-- 3 · La soluzione — Vasile --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">La soluzione</p>
        <h2 class="max-w-[18ch] font-display text-[clamp(2.2rem,4.6vw,4.6rem)] leading-[1.05] font-extrabold tracking-tight">Prenoti il visore in tre tocchi, dal telefono.</h2>
        <div class="mt-12 grid max-w-6xl gap-6 md:grid-cols-3">
            @foreach ([
                ['Entra', 'Ti registri con l\'email della scuola e scegli la classe. Sei subito dentro.', 'bg-lime text-black'],
                ['Scegli', 'Il giorno, la pausa e il visore libero. Vedi subito cosa è occupato.', 'bg-grape text-white'],
                ['Gioca', 'Prendi il visore con il tuo numero. A fine pausa tocca a un altro.', 'bg-white text-black'],
            ] as [$step, $text, $chip])
                <div class="rounded-[2rem] bg-[#141418] p-7 ring-1 ring-white/10">
                    <span class="inline-flex size-12 items-center justify-center rounded-full font-display text-lg font-black {{ $chip }}">{{ $loop->iteration }}</span>
                    <p class="mt-5 font-display text-[clamp(1.4rem,2.2vw,2.2rem)] font-extrabold uppercase">{{ $step }}</p>
                    <p class="mt-2 text-[clamp(1rem,1.35vw,1.35rem)] text-[#C7C7CC]">{{ $text }}</p>
                </div>
            @endforeach
        </div>
        <aside class="notes"><b>Vasile · 1 min.</b> Tre passi, niente di più: è il messaggio da ricordare.</aside>
    </section>

    {{-- 4 · Perché è la migliore — Vasile --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Perché Quest</p>
        <h2 class="max-w-[20ch] font-display text-[clamp(2.2rem,4.4vw,4.4rem)] leading-[1.05] font-extrabold tracking-tight">Non solo prenotazioni: tutto quello che serve ai visori.</h2>
        <dl class="mt-10 grid max-w-6xl gap-x-14 gap-y-7 text-[clamp(1rem,1.4vw,1.4rem)] md:grid-cols-2">
            <div><dt class="font-semibold text-lime">Portalo a casa</dt><dd class="mt-1 text-[#C7C7CC]">Una sera a settimana, con l'ok del prof. Chi non lo riporta viene bloccato.</dd></div>
            <div><dt class="font-semibold text-lime">Adesso, in aula</dt><dd class="mt-1 text-[#C7C7CC]">Sul proiettore i visori liberi e occupati in 3D, senza nomi, aggiornati da soli.</dd></div>
            <div><dt class="font-semibold text-lime">La classe sceglie le app</dt><dd class="mt-1 text-[#C7C7CC]">Proponi un'app, i compagni votano, il prof compra le più votate.</dd></div>
            <div><dt class="font-semibold text-lime">Visori sempre pronti</dt><dd class="mt-1 text-[#C7C7CC]">Segnali un problema in un tocco; dopo ogni uso il visore va caricato e pulito.</dd></div>
            <div><dt class="font-semibold text-lime">Si installa come un'app</dt><dd class="mt-1 text-[#C7C7CC]">Icona sul telefono, schermo intero, funziona su telefono, tablet e PC.</dd></div>
            <div><dt class="font-semibold text-lime">Avvisi e conto alla rovescia</dt><dd class="mt-1 text-[#C7C7CC]">Sai quanto manca alla tua pausa e se il prof ha cambiato qualcosa.</dd></div>
        </dl>
        <aside class="notes"><b>Vasile · 1 min 30 s.</b> Poi passa la parola: «Filippo vi fa vedere perché funziona davvero.»</aside>
    </section>

    {{-- 5 · Le esigenze — Vasile --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Le esigenze</p>
        <h2 class="max-w-[18ch] font-display text-[clamp(2.2rem,4.4vw,4.4rem)] leading-[1.05] font-extrabold tracking-tight">Siamo partiti da chi i visori li usa.</h2>
        <div class="mt-12 flex flex-wrap items-end gap-12">
            <div><p class="font-display text-[clamp(3rem,7vw,7rem)] leading-none font-black text-lime">19</p><p class="mt-2 text-[#8E8E93]">esigenze raccolte</p></div>
            <div><p class="font-display text-[clamp(3rem,7vw,7rem)] leading-none font-black text-white">49</p><p class="mt-2 text-[#8E8E93]">requisiti, tutti nell'app</p></div>
            <p class="max-w-[30ch] pb-3 text-[clamp(1rem,1.4vw,1.4rem)] text-[#C7C7CC]">In ANALISI.md ogni requisito è collegato alla sua esigenza e alla pagina dove si trova.</p>
        </div>
        <p class="mt-10 text-[clamp(1rem,1.5vw,1.5rem)] text-[#C7C7CC]"><span class="text-white">Chi abbiamo ascoltato:</span> noi due, il prof. Andrea Ros, la classe 4B e la classe IFTS.</p>
        <aside class="notes"><b>Vasile · 1 min.</b> Fonti in ANALISI.md: noi due, il prof. Ros, la 4B e l'IFTS, a voce in classe.</aside>
    </section>

    {{-- 6 · Le regole — Filippo --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Perché funziona</p>
        <h2 class="max-w-[20ch] font-display text-[clamp(2.2rem,4.4vw,4.4rem)] leading-[1.05] font-extrabold tracking-tight">Le regole le controlla l'app, non le discussioni.</h2>
        <div class="mt-12 grid max-w-6xl gap-x-14 gap-y-6 text-[clamp(1rem,1.45vw,1.45rem)] text-[#C7C7CC] md:grid-cols-2">
            <p>Ogni classe vede solo i suoi giorni: l'IFTS da lunedì a mercoledì, la 4B giovedì e venerdì.</p>
            <p>Una prenotazione attiva alla volta, e dopo la pausa si salta un turno: tocca a tutti.</p>
            <p>Si prenota e si annulla fino a 30 minuti prima. Le pause passate sono chiuse.</p>
            <p>Gite e vacanze: il prof chiude il giorno e nessuno può prenotare.</p>
            <p>Un visore guasto sparisce dalle prenotazioni e chi l'aveva prenotato riceve un avviso.</p>
            <p><span class="text-lime">{{ $tests }} test automatici</span> provano ogni regola e ogni caso limite.</p>
        </div>
        <aside class="notes"><b>Filippo · 1 min 30 s.</b> Le regole stanno in app/Services/BookingService.php e LoanService.php.</aside>
    </section>

    {{-- 7 · Demo — Filippo --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Demo</p>
        <h2 class="font-display text-[clamp(2.2rem,4.4vw,4.4rem)] leading-[1.05] font-extrabold tracking-tight">Proviamola.</h2>
        <ol class="mt-8 max-w-5xl space-y-3 text-[clamp(1.05rem,1.55vw,1.55rem)] text-[#C7C7CC]">
            @foreach ([
                'Un nuovo allievo si registra, sceglie la classe ed entra subito.',
                'Prenota al volo dalla dashboard, anche dal telefono.',
                'Prova a prenotare un secondo visore: l\'app glielo impedisce.',
                'Il prof segna un visore guasto: chi l\'aveva prenotato vede l\'avviso.',
                'Sul proiettore la pagina Adesso si aggiorna da sola.',
            ] as $i => $step)
                <li class="flex gap-5">
                    <span class="inline-flex size-9 shrink-0 items-center justify-center rounded-full bg-lime font-display text-base font-black text-black">{{ $i + 1 }}</span>
                    <span class="pt-1">{{ $step }}</span>
                </li>
            @endforeach
        </ol>
        <aside class="notes"><b>Filippo alla tastiera, Vasile commenta · 3 min.</b> Prima: php artisan migrate:fresh --seed e php artisan serve.</aside>
    </section>

    {{-- 8 · Per il prof — Filippo --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Per il prof</p>
        <h2 class="max-w-[20ch] font-display text-[clamp(2.2rem,4.4vw,4.4rem)] leading-[1.05] font-extrabold tracking-tight">Il prof gestisce tutto, senza fogli e senza email.</h2>
        <div class="mt-10 grid max-w-6xl gap-x-14 gap-y-6 text-[clamp(1rem,1.4vw,1.4rem)] text-[#C7C7CC] md:grid-cols-2">
            <p><span class="text-white">Orari a calendario:</span> un trimestre, le pause di 4B e IFTS, si cambiano con un tocco.</p>
            <p><span class="text-white">Aiutanti:</span> nomina un allievo subadmin e sceglie cosa può fare.</p>
            <p><span class="text-white">Prestiti:</span> approva, segna la riconsegna, sblocca chi è in ritardo.</p>
            <p><span class="text-white">Visori:</span> guasti, segnalazioni, da caricare e pulire, storico di ogni visore.</p>
            <p><span class="text-white">Avvisi e chiusure:</span> un messaggio per tutti, giorni senza prenotazioni.</p>
            <p><span class="text-white">Statistiche:</span> visori e orari più usati, ritardi, esportazione in Excel e PDF.</p>
        </div>
        <aside class="notes"><b>Filippo · 1 min.</b> Se c'è tempo aprite /admin/statistiche.</aside>
    </section>

    {{-- 9 · Come l'abbiamo costruita — insieme --}}
    <section class="slide">
        <p class="mb-4 font-marker text-[clamp(1.2rem,1.8vw,1.8rem)] text-lime">Come l'abbiamo costruita</p>
        <h2 class="max-w-[20ch] font-display text-[clamp(2.2rem,4.4vw,4.4rem)] leading-[1.05] font-extrabold tracking-tight">Un branch per ogni funzione, un commit per ogni passo.</h2>
        <div class="mt-10 flex flex-wrap gap-12">
            <div><p class="font-display text-[clamp(2.4rem,5vw,5rem)] leading-none font-black text-lime">{{ $commits }}+</p><p class="mt-2 text-[#8E8E93]">commit</p></div>
            <div><p class="font-display text-[clamp(2.4rem,5vw,5rem)] leading-none font-black text-white">{{ $branches }}</p><p class="mt-2 text-[#8E8E93]">branch uniti a main</p></div>
            <div><p class="font-display text-[clamp(2.4rem,5vw,5rem)] leading-none font-black text-white">{{ $prompts }}+</p><p class="mt-2 text-[#8E8E93]">prompt in prompt.md</p></div>
        </div>
        <div class="mt-10 grid max-w-6xl gap-10 text-[clamp(1rem,1.4vw,1.4rem)] md:grid-cols-3">
            <p class="text-[#C7C7CC]"><span class="font-semibold text-white">Tecnologie.</span> Laravel 13, Livewire, Tailwind CSS 4, SQLite, modelli 3D con licenza libera.</p>
            <p class="text-[#C7C7CC]"><span class="font-semibold text-white">GitHub.</span> Repository quest condiviso con il compagno e il prof. .env e vendor esclusi. Consegna: tag v1.0.</p>
            <p class="text-[#C7C7CC]"><span class="font-semibold text-white">Claude Code.</span> Le decisioni le abbiamo prese noi; i risultati li abbiamo provati nel browser e con i test.</p>
        </div>
        <aside class="notes"><b>Insieme · 1 min.</b> Spiegate i permessi che avete dato ai collaboratori e perché.</aside>
    </section>

    {{-- 10 · Chiusura — insieme --}}
    <section class="slide">
        <div class="pointer-events-none absolute inset-0">
            <div class="aurora-blob absolute left-[20%] top-[20%] h-[60%] w-[60%] rounded-full bg-grape/40 blur-[140px]"></div>
        </div>
        <div class="relative">
            <p class="font-marker text-[clamp(1.4rem,2.4vw,2.4rem)] text-lime">la pausa merita di più</p>
            <h2 class="mt-2 font-display text-[clamp(3rem,8vw,8rem)] leading-[0.95] font-black tracking-tight uppercase">Domande?</h2>
            <p class="mt-8 text-[clamp(1.1rem,1.7vw,1.7rem)] text-[#C7C7CC]">Meno attese, nessuna discussione, visori sempre pronti.</p>
            <p class="mt-2 text-[clamp(1.1rem,1.7vw,1.7rem)] text-[#8E8E93]">github.com/quiet00745/quest · Vasile e Filippo</p>
        </div>
        <aside class="notes"><b>Insieme · 30 s.</b> Chiudete con la frase del copione, poi rispondete tutti e due.</aside>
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
