<!DOCTYPE html>
{{--
    Pagine di accesso (login, richiesta di accesso, password...) nel nuovo design:
    a sinistra il visore 3D su un pannello lime con etichette e note a pennarello,
    a destra il modulo. Sul telefono il pannello diventa una fascia in alto.
--}}
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen overflow-x-hidden bg-black text-bone antialiased">
        <div class="pointer-events-none fixed -top-24 -right-24 size-80 rounded-full bg-grape/60 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto grid min-h-svh max-w-6xl items-center gap-6 p-4 sm:p-6 lg:grid-cols-[1.1fr_1fr] lg:gap-10 lg:p-10">
            {{-- Pannello del visore --}}
            <section class="relative overflow-hidden rounded-[2.5rem] bg-lime text-black">
                <p class="pointer-events-none absolute -bottom-10 -left-4 font-display text-[9rem] leading-none font-black text-black/[0.07] select-none sm:text-[12rem]" aria-hidden="true">VR</p>
                <div class="relative flex items-center justify-between p-6 sm:p-8">
                    <a href="{{ route('home') }}" class="flex items-center gap-2 font-display text-lg font-extrabold" wire:navigate>
                        <x-app-logo-icon class="size-8" /> QUEST
                    </a>
                    <img src="{{ asset('images/logo-donbosco-sandona.png') }}" alt="Don Bosco San Donà" class="h-10 w-auto rounded-xl bg-black/85 p-1.5 sm:h-12">
                </div>

                <div class="relative px-6 sm:px-8">
                    <p class="font-marker text-2xl">Ciao,</p>
                    <p class="font-display text-4xl leading-[0.95] font-black uppercase sm:text-5xl">La pausa<br>ti aspetta</p>
                </div>

                <div class="relative h-56 sm:h-72 lg:h-[24rem]">
                    <x-headset-viewer model="quest3" />
                    <span class="pointer-events-none absolute top-6 right-4 flex items-center gap-2 rounded-xl bg-black px-3 py-1.5 text-sm font-semibold text-white sm:right-8">
                        <span class="size-2 rounded-full bg-lime"></span> Solo 4B e IFTS
                    </span>
                    <span class="pointer-events-none absolute bottom-6 left-4 hidden items-center gap-2 rounded-xl bg-black px-3 py-1.5 text-sm font-semibold text-white sm:flex sm:left-8">
                        <span class="size-2 rounded-full bg-grape"></span> Account della scuola
                    </span>
                    <x-doodle type="star" class="absolute top-4 left-8 size-7 text-black" />
                    <x-doodle type="squiggle" class="absolute right-10 bottom-8 h-6 w-16 text-grape" />
                </div>
            </section>

            {{-- Modulo --}}
            <section class="relative">
                <div class="flex flex-col gap-6 rounded-[2.5rem] bg-panel p-7 ring-1 ring-white/10 sm:p-9">
                    {{ $slot }}
                </div>
                <div class="pointer-events-none absolute -top-5 -right-2 rotate-6 rounded-[1.4rem] rounded-bl-md bg-grape px-4 py-2 font-marker text-base text-white shadow-xl">
                    {{ request()->routeIs("register") ? "Benvenuto!" : "Bentornato!" }}
                </div>
            </section>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
