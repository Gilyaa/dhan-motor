@php
    $isPimpinan = auth()->user()->role === 'pimpinan';
    $layout = $isPimpinan ? 'layouts.pimpinan' : 'layouts.admin';

    $heroClass = $isPimpinan
        ? 'bg-gradient-to-r from-emerald-900 via-emerald-800 to-emerald-900'
        : 'bg-gradient-to-r from-slate-900 via-slate-800 to-slate-900';

    $badgeClass = $isPimpinan
        ? 'bg-emerald-50 text-emerald-700 ring-emerald-100'
        : 'bg-blue-50 text-blue-700 ring-blue-100';

    $primaryButtonClass = $isPimpinan
        ? 'bg-emerald-600 hover:bg-emerald-700'
        : 'bg-blue-600 hover:bg-blue-700';

    $primaryFocusClass = $isPimpinan
        ? 'focus:border-emerald-500 focus:ring-emerald-100'
        : 'focus:border-blue-500 focus:ring-blue-100';

    $avatarClass = $isPimpinan ? 'bg-emerald-900' : 'bg-slate-900';
@endphp

@extends($layout, ['title' => 'Profile Settings'])

@section('page_title', 'Profile Settings')

@section('content')
<div class="space-y-8">
    <div class="overflow-hidden rounded-[28px] {{ $heroClass }} text-white shadow-sm">
        <div class="flex flex-col gap-6 px-6 py-8 md:flex-row md:items-center md:justify-between md:px-8">
            <div class="flex items-center gap-4">
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white/10 text-2xl font-bold text-white ring-1 ring-white/20">
                    {{ strtoupper(substr($user->name ?? 'A', 0, 1)) }}
                </div>

                <div>
                    <p class="text-sm font-medium uppercase tracking-[0.2em] text-slate-300">
                        Account Center
                    </p>
                    <h1 class="mt-1 text-2xl font-bold md:text-3xl">
                        {{ $user->name }}
                    </h1>
                    <p class="mt-1 text-sm text-slate-300">
                        {{ $user->email }}
                    </p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="rounded-2xl bg-white/10 px-4 py-4 ring-1 ring-white/10 backdrop-blur-sm">
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-300">Role</p>
                    <p class="mt-2 text-sm font-semibold text-white">
                        {{ auth()->user()->role ?? 'admin' }}
                    </p>
                </div>

                <div class="rounded-2xl bg-white/10 px-4 py-4 ring-1 ring-white/10 backdrop-blur-sm">
                    <p class="text-xs uppercase tracking-[0.18em] text-slate-300">Status</p>
                    <p class="mt-2 text-sm font-semibold text-emerald-300">
                        Akun Aktif
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-8 xl:grid-cols-5">
        <div class="xl:col-span-3">
            <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-slate-200 md:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Informasi Profil</h2>
                        <p class="mt-2 text-sm leading-7 text-slate-600">
                            Perbarui data dasar akun seperti nama dan email pengguna.
                        </p>
                    </div>

                    <div class="hidden rounded-2xl px-3 py-2 text-xs font-semibold ring-1 sm:block {{ $badgeClass }}">
                        Data Akun
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}"
                                   class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:ring-2 {{ $primaryFocusClass }}">
                            @error('name')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Email</label>
                            <input type="email" name="email" value="{{ old('email', $user->email) }}"
                                   class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:ring-2 {{ $primaryFocusClass }}">
                            @error('email')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 border-t border-slate-200 pt-5">
                        <button type="submit"
                                class="inline-flex items-center justify-center rounded-2xl px-6 py-3 text-sm font-semibold text-white transition {{ $primaryButtonClass }}">
                            Simpan Perubahan
                        </button>

                        <p class="text-sm text-slate-500">
                            Pastikan email yang digunakan aktif dan benar.
                        </p>
                    </div>
                </form>
            </div>
        </div>

        <div class="xl:col-span-2">
            <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-slate-200 md:p-8">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Keamanan Akun</h2>
                        <p class="mt-2 text-sm leading-7 text-slate-600">
                            Ganti password untuk menjaga keamanan akses akun Anda.
                        </p>
                    </div>

                    <div class="hidden rounded-2xl bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-100 sm:block">
                        Security
                    </div>
                </div>

                <form action="{{ route('profile.password.update') }}" method="POST" class="mt-6 space-y-5">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Password Saat Ini</label>
                        <input type="password" name="current_password"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                        @error('current_password')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Password Baru</label>
                        <input type="password" name="password"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                        @error('password')
                            <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-semibold text-slate-700">Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation"
                               class="w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-800 outline-none transition focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    </div>

                    <div class="rounded-2xl bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200">
                        Gunakan minimal 8 karakter dan kombinasikan huruf serta angka agar password lebih aman.
                    </div>

                    <div class="border-t border-slate-200 pt-5">
                        <button type="submit"
                                class="inline-flex w-full items-center justify-center rounded-2xl bg-emerald-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                            Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection