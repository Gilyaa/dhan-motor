<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Panel Pimpinan' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <div x-data="{ openSidebar: false }" class="min-h-screen lg:flex">
        <div
            x-show="openSidebar"
            x-transition.opacity
            class="fixed inset-0 z-40 bg-black/40 lg:hidden"
            @click="openSidebar = false"
            style="display: none;"
        ></div>

        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-emerald-900 text-white transform transition-transform duration-300 lg:static lg:translate-x-0"
            :class="openSidebar ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="border-b border-emerald-800 px-6 py-6">
                <h1 class="text-2xl font-bold">Dhan Motor</h1>
                <p class="mt-1 text-sm text-emerald-200">Panel Pimpinan</p>
            </div>

            <div class="flex-1 overflow-y-auto px-4 py-6">
                <p class="mb-4 px-3 text-xs font-semibold uppercase tracking-[0.2em] text-emerald-200">
                    Menu Pimpinan
                </p>

                <nav class="space-y-2">
                    <a href="{{ route('pimpinan.dashboard') }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('pimpinan.dashboard') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-800 hover:text-white' }}">
                        <span>📊</span>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('pimpinan.mobil.index') }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('pimpinan.mobil.*') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-800 hover:text-white' }}">
                        <span>🚗</span>
                        <span>Data Mobil</span>
                    </a>

                    <a href="{{ route('pimpinan.pelanggan.index') }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('pimpinan.pelanggan.*') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-800 hover:text-white' }}">
                        <span>👥</span>
                        <span>Data Pelanggan</span>
                    </a>

                    <a href="{{ route('pimpinan.penjualan.index') }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('pimpinan.penjualan.*') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-800 hover:text-white' }}">
                        <span>💰</span>
                        <span>Data Penjualan</span>
                    </a>

                    <a href="{{ route('pimpinan.lead.index') }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('pimpinan.lead.*') ? 'bg-emerald-800 text-white' : 'text-emerald-100 hover:bg-emerald-800 hover:text-white' }}">
                        <span>📋</span>
                        <span>Data Lead</span>
                    </a>
                </nav>
            </div>

            <div class="space-y-3 p-4">
                <div class="rounded-3xl bg-emerald-800 p-4">
                    <p class="text-sm text-emerald-200">Login sebagai</p>
                    <p class="mt-2 text-lg font-bold">{{ auth()->user()->name ?? 'Pimpinan' }}</p>
                    <p class="text-sm text-emerald-200">{{ auth()->user()->email ?? '-' }}</p>

                    <a href="{{ route('profile.edit') }}"
                       class="mt-4 inline-flex w-full items-center justify-center rounded-2xl bg-emerald-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-emerald-600">
                        Profile Settings
                    </a>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-rose-700">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-h-screen flex-1 flex-col">
            <header class="sticky top-0 z-30 border-b border-slate-200 bg-white">
                <div class="flex items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                    <div class="flex items-center gap-3">
                        <button
                            @click="openSidebar = true"
                            class="rounded-xl border border-slate-200 bg-white px-3 py-2 text-slate-700 shadow-sm lg:hidden"
                            type="button"
                        >
                            ☰
                        </button>

                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">
                                @yield('page_title', 'Dashboard Pimpinan')
                            </h2>
                            <p class="text-sm text-slate-500">
                                Pantau data mobil, pelanggan, penjualan, dan lead showroom.
                            </p>
                        </div>
                    </div>

                    <div class="hidden items-center gap-3 sm:flex">
                        <div class="text-right">
                            <p class="font-semibold text-slate-800">{{ auth()->user()->name ?? 'Pimpinan' }}</p>
                            <p class="text-sm text-slate-500">{{ auth()->user()->role ?? 'pimpinan' }}</p>
                        </div>

                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-emerald-900 text-sm font-bold text-white">
                            {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            @if(session('success'))
                <div class="px-4 pt-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            @if(session('success_profile'))
                <div class="px-4 pt-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        {{ session('success_profile') }}
                    </div>
                </div>
            @endif

            @if(session('success_password'))
                <div class="px-4 pt-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        {{ session('success_password') }}
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="px-4 pt-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>