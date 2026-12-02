<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky collapsible="mobile" class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.header>
                <x-app-logo :sidebar="true" href="{{ route('dashboard') }}" wire:navigate />
                <flux:sidebar.collapse class="lg:hidden" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                @if (auth()->user()->rol === 'admin')
                    <flux:sidebar.group heading="Administración" class="grid">
                        <flux:sidebar.item icon="clipboard-document-list" :href="route('admin.solicitudes')" :current="request()->routeIs('admin.solicitudes')" wire:navigate>
                            Solicitudes
                        </flux:sidebar.item>

                        <flux:sidebar.item icon="calendar-days" :href="route('admin.visita')" :current="request()->routeIs('admin.visita')" wire:navigate>
                            Programar Visita
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif

                @if (auth()->user()->rol === 'adoptante')
                    <flux:sidebar.group heading="Adoptante" class="grid">
                        <flux:sidebar.item icon="heart" :href="route('adoptante.catalogo')" :current="request()->routeIs('adoptante.catalogo')" wire:navigate>
                            Catálogo de Mascotas
                        </flux:sidebar.item>

                        <flux:sidebar.item icon="document-plus" :href="route('adoptante.solicitud')" :current="request()->routeIs('adoptante.solicitud')" wire:navigate>
                            Nueva Solicitud
                        </flux:sidebar.item>
                        
                        <flux:sidebar.item icon="clipboard-document-check" :href="route('adoptante.misSolicitudes')" :current="request()->routeIs('adoptante.misSolicitudes')" wire:navigate>
                            Mis Solicitudes
                        </flux:sidebar.item>

                    </flux:sidebar.group>
                @endif

                @if (auth()->user()->rol === 'refugio')
                    <flux:sidebar.group heading="Refugio" class="grid">
                        <flux:sidebar.item icon="home-modern" :href="route('refugio.mascotas')" :current="request()->routeIs('refugio.mascotas')" wire:navigate>
                            Mis Mascotas
                        </flux:sidebar.item>

                        <flux:sidebar.item icon="plus-circle" :href="route('refugio.registrar')" :current="request()->routeIs('refugio.registrar')" wire:navigate>
                            Registrar Mascota
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

            <flux:spacer />

            <x-desktop-user-menu class="hidden lg:block" :name="auth()->user()->name" />
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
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
