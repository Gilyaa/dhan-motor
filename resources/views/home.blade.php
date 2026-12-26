@extends('layouts.app')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="min-h-screen bg-slate-50">
    <section class="bg-slate-900 text-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 lg:items-center">
                <div>
                    <p class="mb-4 inline-flex rounded-full bg-white/10 px-4 py-2 text-sm font-medium text-slate-200">
                        Showroom Mobil Berkualitas
                    </p>

                    <h1 class="text-4xl font-extrabold leading-tight sm:text-5xl">
                        Temukan Mobil Impian Anda di Dhan Motor
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-7 text-slate-300 sm:text-lg">
                        Kami menyediakan berbagai pilihan mobil dengan kondisi terbaik, harga kompetitif,
                        dan proses transaksi yang aman.
                    </p>

                    <div class="mt-8">
                        <a href="#daftar-mobil"
                           class="inline-flex rounded-2xl bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:bg-slate-200">
                            Lihat Mobil
                        </a>
                    </div>
                </div>

                <div class="rounded-[2rem] bg-white/5 p-6 ring-1 ring-white/10 backdrop-blur-sm">
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
                        <div class="rounded-3xl bg-white px-5 py-6 text-slate-900 shadow-sm">
                            <p class="text-sm text-slate-500">Unit Tersedia</p>
                            <p class="mt-2 text-3xl font-extrabold">{{ $mobils->total() }}</p>
                        </div>

                        <div class="rounded-3xl bg-white/10 px-5 py-6 text-white ring-1 ring-white/10">
                            <p class="text-sm text-slate-300">Transaksi Aman</p>
                            <p class="mt-2 text-3xl font-extrabold">100%</p>
                        </div>

                        <div class="rounded-3xl bg-white/10 px-5 py-6 text-white ring-1 ring-white/10">
                            <p class="text-sm text-slate-300">Layanan Cepat</p>
                            <p class="mt-2 text-3xl font-extrabold">24/7</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
            <form action="{{ route('home') }}" method="GET" class="flex flex-col gap-3 sm:flex-row">
                <input
                    type="text"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari merek, tipe, atau tahun..."
                    class="w-full rounded-2xl border border-slate-300 px-5 py-3 text-sm text-slate-700 focus:border-slate-900 focus:outline-none"
                >

                <button
                    type="submit"
                    class="rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800"
                >
                    Cari
                </button>

                @if(request('q'))
                    <a
                        href="{{ route('home') }}"
                        class="rounded-2xl bg-slate-200 px-6 py-3 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-300"
                    >
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </section>

    <section id="daftar-mobil" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900">Daftar Mobil</h2>
                <p class="mt-2 text-sm text-slate-500">
                    @if(request('q'))
                        Hasil pencarian untuk "{{ request('q') }}"
                    @else
                        Lihat berbagai pilihan mobil yang tersedia.
                    @endif
                </p>
            </div>

            <div class="text-sm text-slate-500">
                Total data: <span class="font-semibold text-slate-900">{{ $mobils->total() }}</span>
            </div>
        </div>

        @if($mobils->count() > 0)
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($mobils as $mobil)
                    @php
                        $gambarUtama = $mobil->gambars->first();
                    @endphp

                    <div class="overflow-hidden rounded-[2rem] bg-white shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="relative">
                            @if($gambarUtama && $gambarUtama->path)
                                <img
                                    src="{{ Storage::url($gambarUtama->path) }}"
                                    alt="{{ $mobil->merek }} {{ $mobil->tipe }}"
                                    class="h-60 w-full object-cover object-center"
                                >
                            @else
                                <div class="flex h-60 items-center justify-center bg-slate-200 text-sm text-slate-500">
                                    Tidak ada gambar
                                </div>
                            @endif

                            <div class="absolute left-4 top-4 rounded-full bg-slate-900/80 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                                {{ $mobil->tahun }}
                            </div>

                            <div class="absolute right-4 top-4 rounded-full bg-emerald-600/90 px-3 py-1 text-xs font-semibold text-white">
                                Tersedia
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-slate-900">
                                {{ $mobil->merek }} {{ $mobil->tipe }}
                            </h3>

                            <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                    <p class="text-slate-500">Tahun</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $mobil->tahun }}</p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                    <p class="text-slate-500">Harga</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        Rp {{ number_format($mobil->harga_jual, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            @if(!empty($mobil->deskripsi))
                                <p class="mt-5 line-clamp-3 text-sm leading-6 text-slate-600">
                                    {{ $mobil->deskripsi }}
                                </p>
                            @endif

                            <div class="mt-6">
                                <a href="{{ route('public.mobil.show', $mobil->id) }}"
                                   class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $mobils->links() }}
            </div>
        @else
            <div class="rounded-[2rem] bg-white px-6 py-16 text-center shadow-sm ring-1 ring-slate-200">
                <h3 class="text-2xl font-bold text-slate-900">Mobil tidak ditemukan</h3>
                <p class="mt-3 text-sm text-slate-500">
                    Tidak ada data mobil yang sesuai dengan pencarian.
                </p>
            </div>
        @endif
    </section>

    @if(isset($mobilsTerjual) && $mobilsTerjual->count() > 0)
        <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-3xl font-extrabold text-slate-900">Mobil Terjual</h2>
                    <p class="mt-2 text-sm text-slate-500">
                        Beberapa unit yang sudah berhasil terjual.
                    </p>
                </div>

                <div class="text-sm text-slate-500">
                    Total ditampilkan: <span class="font-semibold text-slate-900">{{ $mobilsTerjual->count() }}</span>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($mobilsTerjual as $mobil)
                    @php
                        $gambarUtama = $mobil->gambars->first();
                    @endphp

                    <div class="overflow-hidden rounded-[2rem] bg-white shadow-sm ring-1 ring-slate-200 opacity-95">
                        <div class="relative">
                            @if($gambarUtama && $gambarUtama->path)
                                <img
                                    src="{{ Storage::url($gambarUtama->path) }}"
                                    alt="{{ $mobil->merek }} {{ $mobil->tipe }}"
                                    class="h-60 w-full object-cover object-center grayscale"
                                >
                            @else
                                <div class="flex h-60 items-center justify-center bg-slate-200 text-sm text-slate-500">
                                    Tidak ada gambar
                                </div>
                            @endif

                            <div class="absolute left-4 top-4 rounded-full bg-slate-900/80 px-3 py-1 text-xs font-semibold text-white backdrop-blur">
                                {{ $mobil->tahun }}
                            </div>

                            <div class="absolute right-4 top-4 rounded-full bg-red-600/90 px-3 py-1 text-xs font-semibold text-white">
                                Terjual
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-slate-900">
                                {{ $mobil->merek }} {{ $mobil->tipe }}
                            </h3>

                            <div class="mt-4 grid grid-cols-2 gap-3 text-sm">
                                <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                    <p class="text-slate-500">Tahun</p>
                                    <p class="mt-1 font-semibold text-slate-900">{{ $mobil->tahun }}</p>
                                </div>

                                <div class="rounded-2xl bg-slate-50 px-4 py-3">
                                    <p class="text-slate-500">Harga</p>
                                    <p class="mt-1 font-semibold text-slate-900">
                                        Rp {{ number_format($mobil->harga_jual, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            @if(!empty($mobil->deskripsi))
                                <p class="mt-5 line-clamp-3 text-sm leading-6 text-slate-600">
                                    {{ $mobil->deskripsi }}
                                </p>
                            @endif

                            <div class="mt-6">
                                <a href="{{ route('public.mobil.show', $mobil->id) }}"
                                   class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-300">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-3">
            <div>
                <h3 class="text-2xl font-extrabold text-slate-900">Dhan Motor</h3>
                <p class="mt-4 max-w-sm text-sm leading-7 text-slate-600">
                   Alamat :
                </p>

                <div class="mt-5 space-y-2 text-sm text-slate-500">
                    <p>Jl. Sakti, Kuranji, Kec. Taktakan, Kota Serang, Banten 42162</p>
                    <p>Serang, Banten</p>
                </div>
            </div>

            <div>
                <h4 class="text-lg font-bold text-slate-900">Menu</h4>
                <ul class="mt-4 space-y-3 text-sm text-slate-600">
                    <li>
                        <a href="{{ route('home') }}"
                           class="transition hover:text-slate-900">
                            Beranda
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('home') }}#daftar-mobil"
                           class="transition hover:text-slate-900">
                            Daftar Mobil
                        </a>
                    </li>
                    <li>
                        <a href="#"
                           class="transition hover:text-slate-900">
                            Tentang
                        </a>
                    </li>
                </ul>
            </div>

            <div>
                <h4 class="text-lg font-bold text-slate-900">Kontak</h4>
                <div class="mt-4 space-y-3 text-sm text-slate-600">
                    <p>Showroom Dhan Motor</p>

                    <p>
                        <a href="https://wa.me/082219307022"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="transition hover:text-slate-900">
                            WhatsApp: 082219307022
                        </a>
                    </p>

                   <p>
                        <a href="https://www.instagram.com/dhan_motor_serang/"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="transition hover:text-slate-900">
                            Instagram: dhan_motor_serang
                        </a>
                    </p>

                    
                     <p>
                        <a href="https://www.tiktok.com/@dhan.motor.serang"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="transition hover:text-slate-900">
                            Tiktok: Dhan Motor Serang
                        </a>
                    </p>
                    
                </div>
            </div>
        </div>
    </div>
</footer>
@endsection