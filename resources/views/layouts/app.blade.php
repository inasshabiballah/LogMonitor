@php
    $isAdmin = auth()->user()->role === 'admin';
    $routeName = request()->route()?->getName();

    $pages = [
        'dashboard'       => ['Overview', 'Dashboard'],
        'admin.dashboard' => ['Overview', 'Dashboard'],
        'admin.logs'      => ['Monitoring', 'Login Logs'],
        'admin.events'    => ['Monitoring', 'Score Events'],
        'admin.ips'       => ['Security', 'IP Management'],
        'admin.ips.show'  => ['IP Management', 'IP Details'],
        'admin.whitelist' => ['Security', 'Whitelist'],
        'admin.rules'     => ['System', 'Settings'],
        'profile.edit'    => ['Account', 'Profile'],
    ];

    [$section, $pageTitle] = $pages[$routeName] ?? ['LogMonitor', config('app.name', 'LogMonitor')];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $pageTitle }} · {{ config('app.name', 'LogMonitor') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-soc-bg text-soc-text">
        <div x-data="{ mobile: false, collapsed: localStorage.getItem('lm_sidebar') === '1' }"
             x-init="$watch('collapsed', v => localStorage.setItem('lm_sidebar', v ? '1' : '0'))"
             class="min-h-screen">

            {{-- Fond sombre derrière la sidebar (mobile) --}}
            <div x-show="mobile" x-cloak x-transition.opacity @click="mobile = false"
                 class="fixed inset-0 z-30 bg-black/60 lg:hidden"></div>

            {{-- SIDEBAR --}}
            <aside :class="[mobile ? 'translate-x-0' : '-translate-x-full lg:translate-x-0', collapsed ? 'lg:w-20' : 'lg:w-64']"
                   class="fixed inset-y-0 left-0 z-40 w-64 flex flex-col bg-soc-sidebar border-r border-soc-border transition-all duration-200">

                <div class="h-16 flex items-center gap-3 px-4 border-b border-soc-border">
                    <div class="w-9 h-9 shrink-0 rounded-lg bg-soc-primary flex items-center justify-center">
                        <x-icon name="shield" class="w-5 h-5 text-white" />
                    </div>
                    <div :class="collapsed && 'lg:hidden'" class="leading-tight">
                        <p class="font-bold">LogMonitor</p>
                        <p class="text-[10px] uppercase tracking-widest text-soc-muted">Security Monitor</p>
                    </div>
                    <button @click="mobile = false" class="ml-auto lg:hidden text-soc-muted hover:text-soc-text">
                        <x-icon name="close" class="w-5 h-5" />
                    </button>
                </div>

                <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
                    @if($isAdmin)
                        <x-side-link :href="route('admin.dashboard')" icon="home" :active="request()->routeIs('admin.dashboard')">Dashboard</x-side-link>
                        <x-side-link :href="route('admin.logs')" icon="document" :active="request()->routeIs('admin.logs')">Login Logs</x-side-link>
                        <x-side-link :href="route('admin.ips')" icon="globe" :active="request()->routeIs('admin.ips*')">IP Management</x-side-link>
                        <x-side-link :href="route('admin.whitelist')" icon="shield" :active="request()->routeIs('admin.whitelist*')">Whitelist</x-side-link>
                        <x-side-link :href="route('admin.events')" icon="bolt" :active="request()->routeIs('admin.events')">Score Events</x-side-link>
                        <x-side-link :href="route('admin.rules')" icon="sliders" :active="request()->routeIs('admin.rules')">Settings</x-side-link>
                    @else
                        <x-side-link :href="route('dashboard')" icon="home" :active="request()->routeIs('dashboard')">Dashboard</x-side-link>
                    @endif

                    <button type="button" @click="collapsed = !collapsed"
                            class="hidden lg:flex w-full items-center gap-3 px-3 py-2.5 rounded-lg text-sm text-soc-muted hover:bg-white/5 hover:text-soc-text transition-colors"
                            :class="collapsed && 'justify-center'">
                        <span :class="collapsed && 'rotate-180'" class="transition-transform duration-200">
                            <x-icon name="chevron-left" class="w-5 h-5" />
                        </span>
                        <span :class="collapsed && 'lg:hidden'">Collapse</span>
                    </button>
                </nav>

                {{-- Profil + déconnexion --}}
                <div class="border-t border-soc-border p-3">
                    <a href="{{ route('profile.edit') }}"
                       class="flex items-center gap-3 px-2 py-2 rounded-lg hover:bg-white/5 transition-colors"
                       :class="collapsed && 'lg:justify-center'">
                        <div class="w-9 h-9 shrink-0 rounded-full bg-soc-primary/20 text-soc-primary flex items-center justify-center font-semibold">
                            {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <div :class="collapsed && 'lg:hidden'" class="min-w-0 leading-tight">
                            <p class="text-sm font-medium truncate">{{ auth()->user()->name }}</p>
                            <p class="text-xs text-soc-muted truncate">{{ ucfirst(auth()->user()->role) }}</p>
                        </div>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-3 py-2 rounded-lg text-sm text-soc-muted hover:bg-soc-danger/10 hover:text-red-300 transition-colors"
                                :class="collapsed && 'lg:justify-center'" title="Log out">
                            <x-icon name="logout" class="w-5 h-5 shrink-0" />
                            <span :class="collapsed && 'lg:hidden'">Log out</span>
                        </button>
                    </form>
                </div>
            </aside>

            {{-- CONTENU --}}
            <div :class="collapsed ? 'lg:pl-20' : 'lg:pl-64'" class="min-h-screen flex flex-col transition-all duration-200">

                <header class="sticky top-0 z-20 bg-soc-bg/80 backdrop-blur border-b border-soc-border">
                    <div class="flex items-center gap-3 h-16 px-4 sm:px-6">

                        <button @click="mobile = true" class="lg:hidden text-soc-muted hover:text-soc-text" aria-label="Open menu">
                            <x-icon name="menu" class="w-6 h-6" />
                        </button>

                        <div class="min-w-0">
                            <nav class="text-xs text-soc-muted truncate" aria-label="Breadcrumb">
                                LogMonitor <span class="mx-1">/</span> {{ $section }} <span class="mx-1">/</span>
                                <span class="text-soc-text">{{ $pageTitle }}</span>
                            </nav>
                            <h1 class="text-lg font-semibold truncate">{{ $pageTitle }}</h1>
                        </div>

                        <div class="ml-auto flex items-center gap-4">

                            @if($isAdmin)
                                <form method="GET" action="{{ route('admin.logs') }}" class="hidden md:block relative">
                                    <span class="absolute inset-y-0 left-3 flex items-center text-soc-muted">
                                        <x-icon name="search" class="w-4 h-4" />
                                    </span>
                                    <input type="text" name="ip" placeholder="Search IP in logs..."
                                           class="input pl-9 w-56">
                                </form>
                            @endif

                            <div class="hidden sm:flex items-center gap-2 text-xs text-soc-muted"
                                 title="Application et base de données accessibles">
                                <span class="relative flex h-2.5 w-2.5">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-soc-success opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2.5 w-2.5 bg-soc-success"></span>
                                </span>
                                System online
                            </div>

                            <a href="{{ route('profile.edit') }}"
                               class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-lg border border-soc-border hover:bg-white/5 transition-colors text-sm">
                                <x-icon name="user" class="w-4 h-4 text-soc-muted" />
                                {{ auth()->user()->name }}
                            </a>
                        </div>
                    </div>
                </header>

                <main class="flex-1 animate-fade-in">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>