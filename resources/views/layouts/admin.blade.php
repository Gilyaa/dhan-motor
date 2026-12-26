<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-100 text-slate-800">
    <div x-data="{ openSidebar: false }" class="min-h-screen lg:flex">

        {{-- Overlay mobile --}}
        <div
            x-show="openSidebar"
            x-transition.opacity
            class="fixed inset-0 z-40 bg-black/40 lg:hidden"
            @click="openSidebar = false"
            style="display: none;"
        ></div>

        {{-- Sidebar --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 flex w-72 flex-col bg-slate-900 text-white transform transition-transform duration-300 lg:static lg:translate-x-0"
            :class="openSidebar ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="border-b border-slate-800 px-6 py-6">
                <h1 class="text-2xl font-bold">Dhan Motor</h1>
                <p class="mt-1 text-sm text-slate-400">Admin Panel</p>
            </div>

            <div class="flex-1 px-4 py-6">
                <p class="mb-4 px-3 text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">
                    Menu Utama
                </p>

                <nav class="space-y-2">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>📊</span>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.mobil.index') }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('admin.mobil.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>🚗</span>
                        <span>Data Mobil</span>
                    </a>

                    <a href="{{ route('admin.pelanggan.index') }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('admin.pelanggan.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>👤</span>
                        <span>Pelanggan</span>
                    </a>

                    <a href="{{ route('admin.penjualan.index') }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('admin.penjualan.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>💰</span>
                        <span>Penjualan</span>
                    </a>

                    <a href="{{ route('admin.lead.index') }}"
                       class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('admin.lead.*') ? 'bg-slate-800 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                        <span>📩</span>
                        <span>Data Lead</span>
                    </a>
                </nav>
            </div>

            <div class="space-y-3 p-4">
                <div class="rounded-3xl bg-slate-800 p-4">
                    <p class="text-sm text-slate-400">Login sebagai</p>
                    <p class="mt-2 text-lg font-bold">{{ auth()->user()->name ?? 'Admin' }}</p>
                    <p class="text-sm text-slate-400">{{ auth()->user()->email ?? '-' }}</p>

                    <a href="{{ route('profile.edit') }}"
                       class="mt-4 inline-flex w-full items-center justify-center rounded-2xl bg-slate-700 px-4 py-3 text-sm font-semibold text-white transition hover:bg-slate-600">
                        Profile Settings
                    </a>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full rounded-2xl bg-rose-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-rose-700">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content --}}
        <div class="flex min-h-screen flex-1 flex-col lg:min-h-screen">
            {{-- Header --}}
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
                                @yield('page_title', 'Dashboard Admin')
                            </h2>
                            <p class="text-sm text-slate-500">
                                Kelola data showroom dengan lebih rapi dan cepat.
                            </p>
                        </div>
                    </div>

                    <div class="hidden items-center gap-3 sm:flex">
                        <div class="text-right">
                            <p class="font-semibold text-slate-800">{{ auth()->user()->name ?? 'Admin' }}</p>
                            <p class="text-sm text-slate-500">{{ auth()->user()->role ?? 'admin' }}</p>
                        </div>

                        <div class="flex h-11 w-11 items-center justify-center rounded-full bg-slate-900 text-sm font-bold text-white">
                            {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            {{-- Alert success umum --}}
            @if(session('success'))
                <div class="px-4 pt-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            {{-- Alert success profile --}}
            @if(session('success_profile'))
                <div class="px-4 pt-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        {{ session('success_profile') }}
                    </div>
                </div>
            @endif

            {{-- Alert success password --}}
            @if(session('success_password'))
                <div class="px-4 pt-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        {{ session('success_password') }}
                    </div>
                </div>
            @endif

            {{-- Alert error --}}
            @if(session('error'))
                <div class="px-4 pt-4 sm:px-6 lg:px-8">
                    <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                        {{ session('error') }}
                    </div>
                </div>
            @endif

            {{-- Content --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>