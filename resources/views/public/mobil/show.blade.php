@extends('layouts.public')

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Js;

    $hargaMobil = $mobil->harga_jual ?? $mobil->harga ?? null;
    $namaMobil = trim(($mobil->merek ?? '') . ' ' . ($mobil->tipe ?? ''));
    $statusMobil = strtolower($mobil->status ?? 'tersedia');

    $gambarItems = $mobil->gambars
        ? $mobil->gambars
            ->filter(fn ($gambar) => !empty($gambar->path))
            ->map(fn ($gambar) => [
                'url' => Storage::url($gambar->path),
                'alt' => $namaMobil ?: 'Mobil',
            ])
            ->values()
        : collect();

    $deskripsiItems = [];

    if (!empty($mobil->deskripsi)) {
        $deskripsiItems = preg_split('/\R/', $mobil->deskripsi);
        $deskripsiItems = array_filter(array_map(function ($item) {
            return trim($item);
        }, $deskripsiItems));
    }

    $simulasiList = session('hasil_simulasi', []);

    $dpOptions = collect($dpOptions ?? [20])->filter(fn ($item) => $item !== null && $item !== '')->values();
    $tenorOptions = collect($tenorOptions ?? [12, 24, 36, 48, 60])->filter(fn ($item) => $item !== null && $item !== '')->values();

    $selectedDp = old('dp_persen', $dpOptions->first());
    $selectedTenor = old('tenor_bulan', $tenorOptions->first());
@endphp

@section('title', 'Detail Mobil')

@section('content')
<div class="bg-slate-50 py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('home') }}"
               class="inline-flex items-center text-sm font-medium text-slate-600 transition hover:text-blue-600">
                ← Kembali ke daftar mobil
            </a>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="space-y-8 lg:col-span-2">
                <div
                    class="overflow-hidden rounded-[28px] bg-white shadow-sm ring-1 ring-slate-200"
                    x-data="{
                        images: {{ Js::from($gambarItems) }},
                        activeIndex: 0,
                        showLightbox: false,
                        next() {
                            if (!this.images.length) return;
                            this.activeIndex = (this.activeIndex + 1) % this.images.length;
                        },
                        prev() {
                            if (!this.images.length) return;
                            this.activeIndex = (this.activeIndex - 1 + this.images.length) % this.images.length;
                        },
                        setImage(index) {
                            this.activeIndex = index;
                        },
                        openLightbox(index = null) {
                            if (index !== null) this.activeIndex = index;
                            this.showLightbox = true;
                            document.body.classList.add('overflow-hidden');
                        },
                        closeLightbox() {
                            this.showLightbox = false;
                            document.body.classList.remove('overflow-hidden');
                        }
                    }"
                    @keydown.window.escape="closeLightbox()"
                    @keydown.window.arrow-right="showLightbox ? next() : null"
                    @keydown.window.arrow-left="showLightbox ? prev() : null"
                >
                    <div class="relative">
                        @if($gambarItems->count())
                            <img
                                :src="images[activeIndex].url"
                                :alt="images[activeIndex].alt"
                                class="h-[460px] w-full cursor-zoom-in object-cover object-center"
                                @click="openLightbox()"
                            >

                            @if($gambarItems->count() > 1)
                                <div class="pointer-events-none absolute inset-x-0 top-1/2 z-10 flex -translate-y-1/2 justify-between px-4">
                                    <button
                                        type="button"
                                        @click="prev()"
                                        class="pointer-events-auto flex h-11 w-11 items-center justify-center rounded-full bg-white/90 text-lg font-bold text-slate-700 shadow transition hover:bg-white"
                                        aria-label="Gambar sebelumnya"
                                    >
                                        ‹
                                    </button>

                                    <button
                                        type="button"
                                        @click="next()"
                                        class="pointer-events-auto flex h-11 w-11 items-center justify-center rounded-full bg-white/90 text-lg font-bold text-slate-700 shadow transition hover:bg-white"
                                        aria-label="Gambar berikutnya"
                                    >
                                        ›
                                    </button>
                                </div>
                            @endif

                            @if($gambarItems->count() > 1)
                                <div class="absolute bottom-5 left-1/2 z-10 flex -translate-x-1/2 gap-2 rounded-full bg-slate-900/55 px-3 py-2 backdrop-blur-sm">
                                    <template x-for="(image, index) in images" :key="'dot-' + index">
                                        <button
                                            type="button"
                                            @click="setImage(index)"
                                            class="h-2.5 w-2.5 rounded-full transition"
                                            :class="activeIndex === index ? 'bg-white' : 'bg-white/45 hover:bg-white/70'"
                                            aria-label="Pilih gambar"
                                        ></button>
                                    </template>
                                </div>
                            @endif
                        @else
                            <div class="flex h-[460px] items-center justify-center bg-slate-100 text-slate-400">
                                Tidak ada gambar
                            </div>
                        @endif

                        <div class="absolute left-5 top-5 flex flex-wrap gap-2">
                            <span class="rounded-full bg-white/90 px-4 py-2 text-xs font-semibold text-slate-700 shadow">
                                {{ $mobil->tahun ?? 'Tahun -' }}
                            </span>

                            <span class="rounded-full px-4 py-2 text-xs font-semibold text-white shadow {{ $statusMobil === 'terjual' ? 'bg-rose-500' : 'bg-emerald-500' }}">
                                {{ ucfirst($statusMobil) }}
                            </span>
                        </div>
                    </div>

                    <div class="p-6 md:p-8">
                        <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_260px] xl:items-start">
                            <div>
                                <div class="flex flex-wrap items-center gap-3">
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-100">
                                        Detail Kendaraan
                                    </span>

                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 {{ $statusMobil === 'terjual' ? 'bg-rose-50 text-rose-700 ring-rose-100' : 'bg-emerald-50 text-emerald-700 ring-emerald-100' }}">
                                        {{ ucfirst($statusMobil) }}
                                    </span>
                                </div>

                                <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 md:text-4xl">
                                    {{ $namaMobil ?: 'Detail Mobil' }}
                                </h1>

                                <div class="mt-6 flex flex-wrap gap-3">
                                    <div class="inline-flex items-center rounded-2xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700">
                                        Tahun: {{ $mobil->tahun ?? '-' }}
                                    </div>
                                    <div class="inline-flex items-center rounded-2xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700">
                                        Warna: {{ $mobil->warna ?? '-' }}
                                    </div>
                                    <div class="inline-flex items-center rounded-2xl bg-slate-100 px-4 py-2 text-sm font-medium text-slate-700">
                                        Kondisi: {{ $mobil->kondisi ?? '-' }}
                                    </div>
                                </div>
                            </div>

                            <div class="w-full rounded-[28px] bg-gradient-to-br from-blue-50 via-white to-slate-100 p-6 text-right shadow-sm ring-1 ring-blue-100 xl:sticky xl:top-24">
                                <p class="text-sm font-semibold tracking-wide text-blue-600">
                                    Harga Jual
                                </p>

                                @if(!empty($hargaMobil))
                                    <div class="mt-3">
                                        <p class="text-xs font-bold uppercase tracking-[0.25em] text-blue-500">
                                            Rp
                                        </p>
                                        <p class="mt-2 break-words text-4xl font-bold leading-none tracking-tight text-blue-700 sm:text-5xl xl:text-4xl">
                                            {{ number_format($hargaMobil, 0, ',', '.') }}
                                        </p>
                                    </div>
                                @else
                                    <p class="mt-4 text-3xl font-bold leading-none text-blue-700">
                                        -
                                    </p>
                                @endif

                                <div class="mt-5 border-t border-blue-100 pt-4">
                                    <p class="text-xs uppercase tracking-[0.18em] text-slate-500">
                                        Status Unit
                                    </p>
                                    <p class="mt-2 text-sm font-semibold {{ $statusMobil === 'terjual' ? 'text-rose-600' : 'text-emerald-600' }}">
                                        {{ ucfirst($statusMobil) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        @if($gambarItems->count() > 1)
                            <div class="mt-8">
                                <h3 class="text-lg font-bold text-slate-900">Galeri Mobil</h3>

                                <div class="mt-4 grid grid-cols-2 gap-4 md:grid-cols-3">
                                    <template x-for="(image, index) in images" :key="'thumb-' + index">
                                        <button
                                            type="button"
                                            @click="setImage(index); openLightbox(index)"
                                            class="group overflow-hidden rounded-2xl ring-1 ring-slate-200 transition hover:ring-blue-300"
                                            :class="activeIndex === index ? 'ring-2 ring-blue-500' : ''"
                                            aria-label="Lihat gambar mobil ukuran penuh"
                                        >
                                            <img
                                                :src="image.url"
                                                :alt="image.alt"
                                                class="h-32 w-full object-cover object-center transition duration-300 group-hover:scale-105"
                                            >
                                        </button>
                                    </template>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div
                        x-show="showLightbox"
                        x-transition.opacity
                        class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 p-4"
                        style="display: none;"
                        @click.self="closeLightbox()"
                        role="dialog"
                        aria-modal="true"
                    >
                        <button
                            type="button"
                            @click="closeLightbox()"
                            class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full bg-white text-xl font-bold text-slate-700 shadow"
                            aria-label="Tutup gambar penuh"
                        >
                            ×
                        </button>

                        <template x-if="images.length">
                            <div class="relative w-full max-w-6xl">
                                <img
                                    :src="images[activeIndex].url"
                                    :alt="images[activeIndex].alt"
                                    class="max-h-[85vh] w-full rounded-3xl object-contain"
                                >

                                <template x-if="images.length > 1">
                                    <button
                                        type="button"
                                        @click.stop="prev()"
                                        class="absolute left-3 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/95 text-xl font-bold text-slate-700 shadow"
                                        aria-label="Gambar sebelumnya"
                                    >
                                        ‹
                                    </button>
                                </template>

                                <template x-if="images.length > 1">
                                    <button
                                        type="button"
                                        @click.stop="next()"
                                        class="absolute right-3 top-1/2 flex h-12 w-12 -translate-y-1/2 items-center justify-center rounded-full bg-white/95 text-xl font-bold text-slate-700 shadow"
                                        aria-label="Gambar berikutnya"
                                    >
                                        ›
                                    </button>
                                </template>
                            </div>
                        </template>
                    </div>
                </div>

                <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-slate-200 md:p-8">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-900">Informasi Kendaraan</h2>
                        <p class="mt-2 text-sm leading-7 text-slate-600">
                            Halaman ini menampilkan ringkasan informasi unit secara jelas agar calon pelanggan dapat mempertimbangkan kendaraan sebelum menghubungi showroom.
                        </p>
                    </div>

                    <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">Nama Mobil</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">{{ $namaMobil ?: '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">Harga</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">
                                @if(!empty($hargaMobil))
                                    Rp {{ number_format($hargaMobil, 0, ',', '.') }}
                                @else
                                    -
                                @endif
                            </p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">Tahun Produksi</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">{{ $mobil->tahun ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">Warna Kendaraan</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">{{ $mobil->warna ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">Kondisi Unit</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">{{ $mobil->kondisi ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">Status</p>
                            <p class="mt-2 text-lg font-bold {{ $statusMobil === 'terjual' ? 'text-rose-600' : 'text-emerald-600' }}">
                                {{ ucfirst($statusMobil) }}
                            </p>
                        </div>
                    </div>

                    @if(count($deskripsiItems))
                        <div class="mt-6 rounded-3xl bg-slate-50 p-6 ring-1 ring-slate-200">
                            <h3 class="text-lg font-bold text-slate-900">Deskripsi Unit</h3>

                            <div class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
                                @foreach($deskripsiItems as $item)
                                    <p>{{ ltrim($item, "-•0123456789. ") }}</p>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="mt-6 rounded-3xl bg-slate-50 p-6 ring-1 ring-slate-200">
                            <h3 class="text-lg font-bold text-slate-900">Deskripsi Unit</h3>

                            <div class="mt-4 space-y-3 text-sm leading-7 text-slate-600">
                                <p>Mobil tersedia di showroom Dhan Motor.</p>
                                <p>Informasi unit ditampilkan untuk memudahkan calon pembeli.</p>
                                <p>Silakan hubungi showroom untuk detail lebih lanjut.</p>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-slate-200 md:p-8">
                    <h2 class="text-2xl font-bold text-slate-900">Simulasi Kredit Cicilan</h2>
                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Gunakan simulasi ini untuk membandingkan estimasi cicilan dari MUF, OTO, dan BSI OTO.
                    </p>

                    @if(session('error_simulasi'))
                        <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-medium text-rose-700">
                            {{ session('error_simulasi') }}
                        </div>
                    @endif

                    <form action="{{ route('public.simulasi.kredit', $mobil->id) }}" method="POST" class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                        @csrf

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Harga Mobil</label>
                            <input type="text"
                                   value="Rp {{ number_format($hargaMobil ?? 0, 0, ',', '.') }}"
                                   readonly
                                   class="w-full rounded-2xl border border-slate-200 bg-slate-100 px-4 py-3 text-sm text-slate-700">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">DP (%)</label>
                            <select name="dp_persen"
                                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">Pilih DP</option>
                                @foreach($dpOptions as $dp)
                                    <option value="{{ $dp }}" @selected((string) $selectedDp === (string) $dp)>
                                        {{ rtrim(rtrim(number_format((float) $dp, 2, ',', '.'), '0'), ',') }}%
                                    </option>
                                @endforeach
                            </select>
                            @error('dp_persen', 'simulasi')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">Tenor (Bulan)</label>
                            <select name="tenor_bulan"
                                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                                <option value="">Pilih Tenor</option>
                                @foreach($tenorOptions as $tenor)
                                    <option value="{{ $tenor }}" @selected((string) $selectedTenor === (string) $tenor)>
                                        {{ $tenor }} Bulan
                                    </option>
                                @endforeach
                            </select>
                            @error('tenor_bulan', 'simulasi')
                                <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <button type="submit"
                                    class="rounded-2xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                                Hitung Simulasi
                            </button>
                        </div>
                    </form>

                    @if(!empty($simulasiList))
                        <div class="mt-6 grid grid-cols-1 gap-4 xl:grid-cols-3">
                            @foreach($simulasiList as $simulasi)
                                <div class="rounded-3xl border border-slate-200 p-5 shadow-sm">
                                    <div class="flex items-start justify-between gap-4">
                                        <div>
                                            <h3 class="text-lg font-bold text-slate-900">{{ $simulasi['provider'] }}</h3>
                                            <p class="text-sm text-slate-500">{{ ucfirst($simulasi['jenis']) }}</p>
                                            @if(!empty($simulasi['nama_paket']))
                                                <p class="mt-1 text-xs font-medium text-slate-400">{{ $simulasi['nama_paket'] }}</p>
                                            @endif
                                        </div>

                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-100">
                                            {{ $simulasi['tenor_bulan'] }} bulan
                                        </span>
                                    </div>

                                    <div class="mt-4 space-y-2 text-sm text-slate-700">
                                        <div class="flex justify-between gap-4">
                                            <span>Harga mobil</span>
                                            <span class="font-semibold">Rp {{ number_format($simulasi['harga_mobil'], 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between gap-4">
                                            <span>DP ({{ rtrim(rtrim(number_format($simulasi['dp_persen'], 2, ',', '.'), '0'), ',') }}%)</span>
                                            <span class="font-semibold">Rp {{ number_format($simulasi['dp_nominal'], 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between gap-4">
                                            <span>Pokok pembiayaan</span>
                                            <span class="font-semibold">Rp {{ number_format($simulasi['pokok_pembiayaan'], 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between gap-4">
                                            <span>{{ $simulasi['label_biaya'] }} ({{ rtrim(rtrim(number_format($simulasi['persentase'], 2, ',', '.'), '0'), ',') }}%)</span>
                                            <span class="font-semibold">Rp {{ number_format($simulasi['biaya_persentase'], 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between gap-4">
                                            <span>Admin</span>
                                            <span class="font-semibold">Rp {{ number_format($simulasi['admin_fee'], 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between gap-4">
                                            <span>Asuransi</span>
                                            <span class="font-semibold">Rp {{ number_format($simulasi['asuransi'], 0, ',', '.') }}</span>
                                        </div>
                                        <div class="flex justify-between gap-4 border-t border-slate-200 pt-3">
                                            <span>Total pembiayaan</span>
                                            <span class="font-bold text-slate-900">Rp {{ number_format($simulasi['total_pembiayaan'], 0, ',', '.') }}</span>
                                        </div>
                                    </div>

                                    <div class="mt-4 rounded-3xl bg-blue-600 p-5 text-white">
                                        <p class="text-sm text-blue-100">Estimasi Cicilan per Bulan</p>
                                        <p class="mt-2 text-3xl font-bold">
                                            Rp {{ number_format($simulasi['cicilan_per_bulan'], 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-4 rounded-2xl bg-amber-50 px-4 py-3 text-sm text-amber-800 ring-1 ring-amber-200">
                            Hasil simulasi ini bersifat estimasi dan dapat berubah sesuai kebijakan provider, biaya administrasi, asuransi, dan hasil verifikasi.
                        </div>
                    @endif
                </div>
            </div>

            <div class="space-y-8">
                <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    @if($statusMobil === 'tersedia')
                        <h2 class="text-2xl font-bold text-slate-900">Minat Mobil Ini</h2>
                        <p class="mt-2 text-sm leading-7 text-slate-600">
                            Isi data diri Anda untuk mengirim minat pembelian kepada pihak showroom.
                        </p>

                        @if(session('success_minat'))
                            <div class="mt-4 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                                {{ session('success_minat') }}
                            </div>
                        @endif

                        <form action="{{ route('public.lead.store', $mobil->id) }}" method="POST" class="mt-6 space-y-4">
                            @csrf

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Nama</label>
                                <input type="text" name="nama" value="{{ old('nama') }}"
                                       class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                @error('nama', 'minat')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">No HP</label>
                                <input type="text" name="no_hp" value="{{ old('no_hp') }}"
                                       class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                @error('no_hp', 'minat')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Alamat</label>
                                <textarea name="alamat" rows="4"
                                          class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">{{ old('alamat') }}</textarea>
                                @error('alamat', 'minat')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">Catatan</label>
                                <textarea name="catatan" rows="4"
                                          class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100"
                                          placeholder="Contoh: ingin survey unit, tanya kredit, dll">{{ old('catatan') }}</textarea>
                                @error('catatan', 'minat')
                                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                    class="w-full rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                                Kirim Minat
                            </button>

                            <div class="relative flex items-center justify-center pt-2">
                                <div class="border-t border-slate-200 w-full"></div>
                                <span class="bg-white px-3 text-xs text-slate-400">atau</span>
                            </div>

                            <a href="https://wa.me/6282219307022?text={{ urlencode('Halo Dhan Motor, saya ingin bertanya tentang unit ' . ($namaMobil ?: 'mobil ini') . (!empty($hargaMobil) ? ' (Harga: Rp ' . number_format($hargaMobil, 0, ',', '.') . ')' : '')) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex w-full items-center justify-center gap-2 rounded-2xl bg-emerald-50 px-5 py-3 text-sm font-semibold text-emerald-700 ring-1 ring-emerald-200 transition hover:bg-emerald-100">
                                <span>💬</span> Tanya Langsung via WhatsApp
                            </a>
                        </form>
                    @else
                        <h2 class="text-2xl font-bold text-slate-900">Mobil Sudah Terjual</h2>
                        <p class="mt-2 text-sm leading-7 text-slate-600">
                            Unit ini sudah tidak tersedia. Namun Anda masih bisa menghubungi showroom untuk mencari mobil serupa atau unit lain yang masih tersedia.
                        </p>

                        <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-4 text-sm font-medium text-rose-700">
                            Status unit: mobil ini sudah terjual.
                        </div>

                        <div class="mt-6 space-y-3">
                            <a href="{{ route('home') }}#daftar-mobil"
                               class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                Lihat Mobil Lain
                            </a>

                            <a href="https://wa.me/6282219307022?text={{ urlencode('Halo Dhan Motor, saya ingin mencari mobil serupa dengan ' . ($namaMobil ?: 'unit ini')) }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-300">
                                Hubungi untuk Unit Serupa
                            </a>
                        </div>
                    @endif
                </div>

                <div class="rounded-[28px] bg-slate-900 p-6 text-white shadow-sm">
                    <h3 class="text-xl font-bold">Kenapa memilih lewat website?</h3>
                    <div class="mt-4 space-y-3 text-sm leading-7 text-slate-300">
                        <p>Informasi unit bisa dilihat dengan lebih cepat dan lebih nyaman dari mana saja.</p>
                        <p>Simulasi kredit membantu pelanggan memperkirakan kemampuan pembayaran sebelum berkonsultasi lebih lanjut.</p>
                        <p>Form minat memudahkan showroom untuk menindaklanjuti calon pelanggan dengan lebih cepat.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection