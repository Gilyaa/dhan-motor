<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dhan Motor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f8fafc] text-slate-800">
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-6 py-10">
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,rgba(19,28,51,0.08),transparent_38%)]"></div>
        <div class="absolute -top-24 left-1/2 h-72 w-72 -translate-x-1/2 rounded-full bg-slate-200/40 blur-3xl"></div>

        <div class="relative w-full max-w-md">
            <div class="mb-8 text-center">
                <div class="mx-auto inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 shadow-sm">
                    <span class="h-2 w-2 rounded-full bg-[#131c33]"></span>
                    <span class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-600">
                        Dhan Motor
                    </span>
                </div>

                <h1 class="mt-6 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                    Masuk ke Dashboard
                </h1>
                <p class="mt-3 text-sm leading-6 text-slate-600 sm:text-base">
                    Akses khusus untuk admin dan pimpinan showroom.
                </p>
            </div>

            <div class="rounded-[28px] border border-slate-200/80 bg-white/95 p-8 shadow-[0_24px_80px_rgba(15,23,42,0.10)] backdrop-blur sm:p-9">
                <div class="mb-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">
                        Login Internal
                    </p>
                    <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900">
                        Selamat datang kembali
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-slate-600">
                        Gunakan akun yang telah dibuat oleh administrator.
                    </p>
                </div>

                <x-auth-session-status class="mb-4" :status="session('status')" />

                <form method="POST" action="{{ route('login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-2 block text-sm font-medium text-slate-700">
                            Email
                        </label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            autocomplete="username"
                            placeholder="nama@email.com"
                            class="block w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#131c33] focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-200"
                        >
                        <x-input-error :messages="$errors->get('email')" class="mt-2 text-sm text-rose-600" />
                    </div>

                    <div>
                        <div class="mb-2 flex items-center justify-between gap-4">
                            <label for="password" class="block text-sm font-medium text-slate-700">
                                Password
                            </label>

                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}"
                                   class="text-sm font-medium text-[#131c33] transition hover:text-slate-900">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="block w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3.5 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-[#131c33] focus:bg-white focus:outline-none focus:ring-4 focus:ring-slate-200"
                        >
                        <x-input-error :messages="$errors->get('password')" class="mt-2 text-sm text-rose-600" />
                    </div>

                    <div class="flex items-center justify-between">
                        <label for="remember_me" class="inline-flex items-center gap-3">
                            <input
                                id="remember_me"
                                type="checkbox"
                                name="remember"
                                class="rounded border-slate-300 text-[#131c33] shadow-sm focus:ring-2 focus:ring-slate-300"
                            >
                            <span class="text-sm text-slate-600">Ingat saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center rounded-2xl bg-[#131c33] px-4 py-3.5 text-sm font-semibold text-white shadow-[0_10px_24px_rgba(19,28,51,0.22)] transition hover:bg-[#0f172a] focus:outline-none focus:ring-4 focus:ring-slate-300"
                    >
                        Masuk
                    </button>
                </form>
            </div>

            <p class="mt-6 text-center text-sm text-slate-500">
                Akses hanya untuk pengguna internal yang telah terdaftar.
            </p>
        </div>
    </div>
</body>
</html>