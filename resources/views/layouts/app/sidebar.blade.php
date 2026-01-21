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
                <flux:sidebar.group :heading="__('Menu Utama')" class="grid">
                    <flux:sidebar.item icon="home" :href="route('dashboard')" :current="request()->routeIs('dashboard')" wire:navigate>
                        {{ __('Dashboard') }}
                    </flux:sidebar.item>

                    @if(in_array(auth()->user()->role, ['petugas', 'admin']))
                        <flux:sidebar.item icon="arrow-right-circle" :href="route('petugas.entry')" :current="request()->routeIs('petugas.entry')" wire:navigate>
                            {{ __('Entry Parkir') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="arrow-left-circle" :href="route('petugas.exit')" :current="request()->routeIs('petugas.exit')" wire:navigate>
                            {{ __('Exit Parkir') }}
                        </flux:sidebar.item>
                    @endif
                </flux:sidebar.group>

                @if(auth()->user()->role === 'admin')
                    <flux:sidebar.group :heading="__('Admin')" class="grid mt-4 border-t border-zinc-200 dark:border-zinc-700 pt-4">
                        <flux:sidebar.item icon="map" :href="route('admin.zones')" :current="request()->routeIs('admin.zones')" wire:navigate>
                            {{ __('Manajemen Zona') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="truck" :href="route('admin.tipe-kendaraans')" :current="request()->routeIs('admin.tipe-kendaraans')" wire:navigate>
                            {{ __('Tipe Kendaraan') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="currency-dollar" :href="route('admin.tarif-parkirs')" :current="request()->routeIs('admin.tarif-parkirs')" wire:navigate>
                            {{ __('Tarif Parkir') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="users" :href="route('admin.members')" :current="request()->routeIs('admin.members')" wire:navigate>
                            {{ __('Member') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="identification" :href="route('admin.users')" :current="request()->routeIs('admin.users')" wire:navigate>
                            {{ __('Manajemen User') }}
                        </flux:sidebar.item>
                        <flux:sidebar.item icon="chart-bar" :href="route('admin.reports')" :current="request()->routeIs('admin.reports')" wire:navigate>
                            {{ __('Laporan') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @elseif(auth()->user()->role === 'owner')
                    <flux:sidebar.group :heading="__('Owner')" class="grid mt-4 border-t border-zinc-200 dark:border-zinc-700 pt-4">
                        <flux:sidebar.item icon="chart-bar" :href="route('owner.dashboard')" :current="request()->routeIs('owner.dashboard')" wire:navigate>
                            {{ __('Dashboard') }}
                        </flux:sidebar.item>
                    </flux:sidebar.group>
                @endif
            </flux:sidebar.nav>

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
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>
