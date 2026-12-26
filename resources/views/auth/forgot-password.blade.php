<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Dhan Motor</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50">
    <div class="min-h-screen">
        <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10">
            <div class="absolute inset-0">
                <div class="absolute left-1/2 top-0 h-72 w-72 -translate-x-1/2 rounded-full bg-slate-200/40 blur-3xl"></div>
                <div class="absolute bottom-0 left-0 h-72 w-72 rounded-full bg-slate-100 blur-3xl"></div>
                <div class="absolute right-0 top-1/3 h-72 w-72 rounded-full bg-slate-100 blur-3xl"></div>
            </div>

            <div class="relative z-10 w-full max-w-md">
                <div class="mb-6 text-center">
                    <div class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-[11px] font-semibold uppercase tracking-[0.28em] text-slate-600 shadow-sm ring-1 ring-slate-200">
                        <span class="h-2 w-2 rounded-full bg-slate-900"></span>
                        Dhan Motor
                    </div>

                    <h1 class="mt-6 text-4xl font-bold tracking-tight text-slate-900">
                        Lupa Password
                    </h1>

                    <p class="mt-3 text-sm leading-6 text-slate-600">
                        Masukkan email akun Anda untuk menerima link reset password.
                    </p>
                </div>

                <div class="rounded-[28px] bg-white p-8 shadow-[0_20px_60px_rgba(15,23,42,0.12)] ring-1 ring-slate-200">
                    <div class="mb-6">
                        <p class="text-xs font-semibold uppercase tracking-[0.24em] text-slate-500">
                            Reset Password
                        </p>
                        <h2 class="mt-3 text-3xl font-bold text-slate-900">
                            Atur ulang akses akun
                        </h2>
                        <p class="mt-2 text-sm leading-6 text-slate-600">
                            Gunakan email yang terdaftar pada akun admin atau pimpinan showroom.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="mb-5 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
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
                                placeholder="nama@email.com"
                                class="w-full rounded-2xl border border-slate-300 bg-slate-50 px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-slate-900 focus:bg-white focus:ring-4 focus:ring-slate-200"
                            >
                            @error('email')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-900 px-5 py-3.5 text-sm font-semibold text-white shadow-lg shadow-slate-900/20 transition hover:bg-slate-800">
                            Kirim Link Reset Password
                        </button>
                    </form>
                </div>

                <p class="mt-6 text-center text-sm text-slate-500">
                    Sudah ingat password?
                    <a href="{{ route('login') }}" class="font-semibold text-slate-900 hover:text-slate-700">
                        Kembali ke login
                    </a>
                </p>

                <p class="mt-6 text-center text-xs text-slate-500">
                    Akses hanya untuk pengguna internal yang telah terdaftar.
                </p>
            </div>
        </div>
    </div>
</body>
</html>