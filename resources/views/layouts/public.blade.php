<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dhan Motor')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="sticky top-0 z-50 border-b border-slate-200 bg-white/95 backdrop-blur">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-slate-900 text-sm font-bold text-white">
                    DM
                </div>
                <div>
                    <p class="text-lg font-bold text-slate-900">Dhan Motor</p>
                    <p class="text-xs text-slate-500">Showroom Mobil Berkualitas</p>
                </div>
            </a>

            <nav class="hidden items-center gap-6 md:flex">
                <a href="{{ route('home') }}" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">
                    Beranda
                </a>
                <a href="{{ route('home') }}#daftar-mobil" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">
                    Daftar Mobil
                </a>
                <a href="{{ route('home') }}#tentang" class="text-sm font-medium text-slate-600 transition hover:text-blue-600">
                    Tentang
                </a>
            </nav>

            <a href="{{ route('home') }}#daftar-mobil"
               class="hidden rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700 md:inline-flex">
                Lihat Unit
            </a>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl grid-cols-1 gap-8 px-4 py-10 sm:px-6 lg:grid-cols-3 lg:px-8">
            <div>
                <h3 class="text-lg font-bold text-slate-900">Dhan Motor</h3>
                <p class="mt-3 text-sm leading-7 text-slate-600">
                    Website showroom mobil yang membantu calon pelanggan melihat detail unit, menghitung simulasi cicilan, dan mengirim minat pembelian secara online.
                </p>
            </div>

            <div>
                <h3 class="text-lg font-bold text-slate-900">Menu</h3>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li><a href="{{ route('home') }}" class="transition hover:text-blue-600">Beranda</a></li>
                    <li><a href="{{ route('home') }}#daftar-mobil" class="transition hover:text-blue-600">Daftar Mobil</a></li>
                    <li><a href="{{ route('home') }}#tentang" class="transition hover:text-blue-600">Tentang</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-lg font-bold text-slate-900">Kontak</h3>
                <div class="mt-3 space-y-2 text-sm text-slate-600">
                    <p>Showroom Dhan Motor</p>
                    <p>Serang, Banten</p>
                    <p>Telepon / WhatsApp: 082219307022</p>
                </div>
            </div>
        </div>

        <div class="border-t border-slate-200 py-4 text-center text-sm text-slate-500">
            © {{ date('Y') }} Dhan Motor. Semua hak dilindungi.
        </div>
    </footer>
</body>
</html>