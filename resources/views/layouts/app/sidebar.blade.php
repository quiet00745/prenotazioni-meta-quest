<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-black text-white antialiased">
        {{-- Bagliore colorato fisso in alto, come nella home --}}
        <div class="pointer-events-none fixed inset-x-0 -top-40 -z-0 mx-auto h-96 max-w-4xl rounded-full bg-gradient-to-r from-grape/20 via-grape/10 to-lime/10 blur-3xl"></div>

        <flux:sidebar sticky collapsible="mobile" class="border-e border-white/10 bg-zinc-950/70 backdrop-blur-xl">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                <flux:sidebar.group heading="Quest" class="grid">
                    <flux:sidebar.item icon="squares-2x2" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        Dashboard
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="calendar-days" :href="route('bookings.index')" :current="request()->routeIs('bookings.index')" wire:navigate>
                        Prenota
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="home" :href="route('loans.index')" :current="request()->routeIs('loans.index')" wire:navigate>
                        Prestito a casa
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="light-bulb" :href="route('proposals.index')" :current="request()->routeIs('proposals.index')" wire:navigate>
                        Proposte di app
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="exclamation-triangle" :href="route('reports.create')" :current="request()->routeIs('reports.create')" wire:navigate>
                        Segnala un problema
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="tv" :href="route('now')" target="_blank">
                        Adesso (da proiettare)
                    </flux:sidebar.item>
                    <flux:sidebar.item icon="sparkles" :href="route('home')">
                        Scopri i visori
                    </flux:sidebar.item>
                </flux:sidebar.group>

                @can('admin')
                    <flux:sidebar.group heading="Amministrazione" class="grid">
                        @can('gestire_utenti')
                            @php($pending = \App\Models\User::where('status', 'in_attesa')->count())
                            <flux:sidebar.item icon="users" :href="route('admin.users')" :current="request()->routeIs('admin.users')" :badge="$pending ?: null" wire:navigate>
                                Utenti
                            </flux:sidebar.item>
                        @endcan
                        @can('approvare_prestiti')
                            @php($pendingLoans = \App\Models\Loan::where('status', 'in_attesa')->count())
                            <flux:sidebar.item icon="arrow-path-rounded-square" :href="route('admin.loans')" :current="request()->routeIs('admin.loans')" :badge="$pendingLoans ?: null" wire:navigate>
                                Prestiti
                            </flux:sidebar.item>
                        @endcan
                        @can('gestire_visori')
                            <flux:sidebar.item icon="cube" :href="route('admin.headsets')" :current="request()->routeIs('admin.headsets')" wire:navigate>
                                Visori
                            </flux:sidebar.item>
                        @endcan
                        @can('gestire_prenotazioni')
                            <flux:sidebar.item icon="chart-bar" :href="route('admin.stats')" :current="request()->routeIs('admin.stats')" wire:navigate>
                                Statistiche
                            </flux:sidebar.item>
                        @endcan
                        @can('gestire_orari')
                            <flux:sidebar.item icon="megaphone" :href="route('admin.notices')" :current="request()->routeIs('admin.notices')" wire:navigate>
                                Avvisi e chiusure
                            </flux:sidebar.item>
                        @endcan
                        @can('gestire_orari')
                            <flux:sidebar.item icon="clock" :href="route('admin.terms')" :current="request()->routeIs('admin.terms', 'admin.breaks')" wire:navigate>
                                Trimestri e orari
                            </flux:sidebar.item>
                        @endcan
                    </flux:sidebar.group>
                @endcan
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="sticky top-0 z-40 border-b border-white/10 bg-black/60 backdrop-blur-xl lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <flux:avatar
                                    :name="auth()->user()->name"
                                    :initials="auth()->user()->initials()"
                                />

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <flux:heading class="truncate">{{ auth()->user()->name }}</flux:heading>
                                    <flux:text class="truncate">{{ auth()->user()->email }}</flux:text>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>
                            {{ __('Settings') }}
                        </flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item
                            as="button"
                            type="submit"
                            icon="arrow-right-start-on-rectangle"
                            class="w-full cursor-pointer"
                            data-test="logout-button"
                        >
                            {{ __('Log out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @persist('toast')
            <flux:toast.group>
                <flux:toast />
            </flux:toast.group>
        @endpersist

        @fluxScripts
    </body>
</html>
