@props(['model' => 'quest3', 'autoRotate' => true, 'scrollFrom' => null, 'scrollTo' => null, 'lockedOrbit' => null])

{{--
    Visore in 3D (R32).
    Se in public/models/ c'è il file del modello (es. quest3.glb) lo mostra con <model-viewer>:
    si ruota col dito/mouse e sul telefono si può vedere in realtà aumentata (pulsante AR).
    Se il file non c'è ancora, mostra un visore disegnato in CSS che galleggia.

    Con scroll-from e scroll-to (es. "-40deg 80deg" → "320deg 70deg") il visore non si tocca:
    ruota da solo mentre si scorre la pagina (lo fa resources/js/app.js cambiando camera-orbit).

    Con locked-orbit (es. "30deg 78deg", oppure "30deg 78deg 75%" per avvicinarlo) il visore sta fermo in quella posizione e non si tocca:
    app.js lo "sblocca" (si gira col dito/mouse) solo quando l'animazione della homepage è finita,
    e lo rimette fermo in posizione appena si torna a scorrere verso l'alto.
--}}
@php
    $file = "models/{$model}.glb";
    // Angoli + distanza della telecamera: se la distanza non c'è, model-viewer la sceglie da solo ("auto").
    $lockedOrbit = $lockedOrbit && count(explode(' ', trim($lockedOrbit))) < 3 ? "{$lockedOrbit} auto" : $lockedOrbit;
@endphp

@if (file_exists(public_path($file)))
    <model-viewer
        src="{{ asset($file) }}"
        alt="Modello 3D del {{ \App\Models\Headset::MODELS[$model] ?? 'visore' }}"
        @if ($scrollFrom)
            camera-orbit="{{ $scrollFrom }} auto"
            data-scroll-from="{{ $scrollFrom }}"
            data-scroll-to="{{ $scrollTo ?? $scrollFrom }}"
            interpolation-decay="80"
            disable-zoom
            touch-action="pan-y"
        @elseif ($lockedOrbit)
            camera-orbit="{{ $lockedOrbit }}"
            data-locked-orbit="{{ $lockedOrbit }}"
            disable-zoom
            touch-action="pan-y"
        @else
            camera-controls
            disable-zoom {{-- la rotella del mouse deve scorrere la pagina, non ingrandire il visore --}}
            touch-action="pan-y"
            ar
            @if ($autoRotate) auto-rotate auto-rotate-delay="0" rotation-per-second="18deg" @endif
        @endif
        shadow-intensity="{{ $scrollFrom ? 0 : 1 }}" {{-- l'ombra, tagliata ai bordi del riquadro che si muove, lascerebbe delle righe --}}
        exposure="1.1"
        environment-image="neutral"
        interaction-prompt="none"
        {{ $attributes->merge(['class' => 'block h-full w-full bg-transparent']) }}
        style="--poster-color: transparent;"
    ></model-viewer>
@else
    <div {{ $attributes->merge(['class' => 'flex h-full w-full items-center justify-center [perspective:1200px]']) }}>
        <div class="quest-float relative w-[72%] max-w-md">
            {{-- Cinghia --}}
            <div class="absolute inset-x-[-6%] top-[38%] h-[16%] rounded-full bg-gradient-to-b from-zinc-700 to-zinc-900 shadow-inner"></div>
            {{-- Corpo del visore --}}
            <div @class([
                'relative aspect-[2.1/1] rounded-[38%/48%] shadow-[0_40px_80px_-20px_rgba(56,189,248,0.35)] ring-1 ring-white/10',
                'bg-gradient-to-br from-zinc-100 via-zinc-300 to-zinc-500' => $model === 'quest3',
                'bg-gradient-to-br from-zinc-200 via-zinc-100 to-zinc-400' => $model === 'quest2',
            ])>
                {{-- Riflesso --}}
                <div class="absolute inset-x-[12%] top-[8%] h-[22%] rounded-full bg-white/50 blur-md"></div>
                {{-- Sensori frontali: tre "pillole" sul Quest 3, quattro punti sul Quest 2 --}}
                @if ($model === 'quest3')
                    <div class="absolute inset-0 flex items-center justify-center gap-[9%]">
                        @foreach (range(1, 3) as $i)
                            <span class="h-[38%] w-[7%] rounded-full bg-gradient-to-b from-zinc-900 to-zinc-700 ring-2 ring-zinc-400/60"></span>
                        @endforeach
                    </div>
                @else
                    @foreach (['left-[8%] top-[18%]', 'right-[8%] top-[18%]', 'left-[8%] bottom-[18%]', 'right-[8%] bottom-[18%]'] as $pos)
                        <span class="absolute {{ $pos }} size-[7%] rounded-full bg-zinc-800 ring-2 ring-zinc-400/60"></span>
                    @endforeach
                @endif
            </div>
            {{-- Ombra --}}
            <div class="mx-auto mt-8 h-4 w-2/3 rounded-full bg-sky-500/30 blur-2xl"></div>
        </div>
    </div>
@endif
