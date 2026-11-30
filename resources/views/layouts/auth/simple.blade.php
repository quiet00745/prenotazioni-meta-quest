<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-black text-white antialiased">
        {{-- Stesso bagliore della home --}}
        <div class="pointer-events-none fixed inset-x-0 top-10 mx-auto h-96 max-w-2xl rounded-full bg-gradient-to-r from-sky-500/25 via-indigo-500/25 to-fuchsia-500/25 blur-3xl"></div>

        <div class="relative flex min-h-svh flex-col items-center justify-center gap-6 p-6 md:p-10">
            <div class="flex w-full max-w-sm flex-col gap-2">
                {{-- Loghi: la scuola a sinistra, Quest a destra, separati da una linea sottile --}}
                <div class="mb-2 flex items-center justify-center gap-5">
                    <img src="{{ asset('images/logo-donbosco-sandona.png') }}" alt="Don Bosco San Donà" class="h-12 w-auto sm:h-14">
                    <span class="h-12 w-px bg-white/20" aria-hidden="true"></span>
                    <a href="{{ route('home') }}" class="flex flex-col items-center gap-1 font-medium" wire:navigate>
                        <x-app-logo-icon class="size-12 sm:size-14" />
                        <span class="text-base font-semibold tracking-tight">Quest</span>
                    </a>
                </div>
                <div class="flex flex-col gap-6 rounded-[2rem] bg-white/5 p-7 ring-1 ring-white/10 backdrop-blur-xl">
                    {{ $slot }}
                </div>
            </div>
        </div>

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
