@extends('layouts.public')

@section('title', 'Dhan Motor - Showroom Mobil')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-slate-800 to-blue-900 text-white">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-10 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:px-8 lg:py-24">
        <div class="flex flex-col justify-center">
            <span class="inline-flex w-fit items-center rounded-full bg-white/10 px-4 py-2 text-sm font-medium text-blue-100 ring-1 ring-white/15">
                Showroom Mobil Dhan Motor
            </span>

            <h1 class="mt-6 text-4xl font-bold leading-tight sm:text-5xl">
                Temukan Mobil Impian Anda dengan Lebih Mudah
            </h1>

            <p class="mt-5 max-w-2xl text-base leading-8 text-slate-200">
                Lihat katalog mobil, cek detail unit, hitung simulasi cicilan, dan kirim minat pembelian secara online melalui website Dhan Motor.
            </p>

            <div class="mt-8 flex flex-wrap gap-4">
                <a href="#daftar-mobil"
                   class="rounded-2xl bg-blue-500 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-400">
                    Lihat Daftar Mobil
                </a>

                <a href="#tentang"
                   class="rounded-2xl border border-white/20 bg-white/5 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                    Tentang Showroom
                </a>
            </div>
        </div>

        <div class="flex items-center justify-center">
            <div class="w-full max-w-xl rounded-[2rem] border border-white/10 bg-white/10 p-4 shadow-2xl backdrop-blur">
                <div class="rounded-[1.5rem] bg-white p-4">
                    @if($mobils->count() && $mobils->first()->gambar)
                        <img src="{{ asset('storage/' . $mobils->first()->gambar) }}"
                             alt="{{ $mobils->first()->merek }} {{ $mobils->first()->tipe }}"
                             class="h-[320px] w-full rounded-[1.25rem] object-cover">
                    @else
                        <div class="flex h-[320px] w-full items-center justify-center rounded-[1.25rem] bg-slate-100 text-slate-400">
                            Preview Mobil
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-10">
    <div class="mx-auto grid max-w-7xl grid-cols-1 gap-4 px-4 sm:px-6 md:grid-cols-3 lg:px-8">
        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm font-medium text-slate-500">Total Mobil</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $mobils->count() }}</p>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm font-medium text-slate-500">Fitur Website</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">Simulasi</p>
        </div>

        <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
            <p class="text-sm font-medium text-slate-500">Layanan</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">Minat Online</p>
        </div>
    </div>
</section>

<section id="daftar-mobil" class="py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Daftar Mobil</h2>
                <p class="mt-2 text-sm text-slate-500">
                    Pilih mobil yang sesuai dengan kebutuhan dan anggaran Anda.
                </p>
            </div>
        </div>

        @if($mobils->count())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach($mobils as $mobil)
                    <div class="group overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="relative overflow-hidden">
                            @if($mobil->gambar)
                                <img src="{{ asset('storage/' . $mobil->gambar) }}"
                                     alt="{{ $mobil->merek }} {{ $mobil->tipe }}"
                                     class="h-60 w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="flex h-60 items-center justify-center bg-slate-100 text-slate-400">
                                    Tidak ada gambar
                                </div>
                            @endif

                            <div class="absolute left-4 top-4 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-slate-700 shadow-sm">
                                {{ $mobil->tahun ?? 'Tahun -' }}
                            </div>
                        </div>

                        <div class="p-6">
                            <h3 class="text-xl font-bold text-slate-900">
                                {{ $mobil->merek }} {{ $mobil->tipe }}
                            </h3>

                            <p class="mt-2 text-sm text-slate-500">
                                {{ $mobil->warna ?? '-' }} • {{ $mobil->transmisi ?? '-' }} • {{ $mobil->bahan_bakar ?? '-' }}
                            </p>

                            <p class="mt-4 text-2xl font-bold text-blue-700">
                                Rp {{ number_format($mobil->harga, 0, ',', '.') }}
                            </p>

                            <div class="mt-5 flex items-center justify-between">
                                <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                    {{ $mobil->status ?? 'Tersedia' }}
                                </span>

                                <a href="{{ route('public.mobil.show', $mobil->id) }}"
                                   class="inline-flex items-center rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-600">
                                    Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="rounded-3xl bg-white p-10 text-center shadow-sm ring-1 ring-slate-200">
                <p class="text-lg font-semibold text-slate-900">Belum ada data mobil</p>
                <p class="mt-2 text-sm text-slate-500">
                    Data mobil akan tampil di halaman ini setelah ditambahkan oleh admin.
                </p>
            </div>
        @endif
    </div>
</section>

<section id="tentang" class="bg-white py-14">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 lg:grid-cols-2">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">Tentang Dhan Motor</h2>
                <p class="mt-4 text-sm leading-8 text-slate-600">
                    Dhan Motor menyediakan informasi mobil secara online agar calon pelanggan dapat melihat katalog kendaraan, membaca detail unit, melakukan simulasi cicilan, dan mengirim minat pembelian dengan lebih praktis.
                </p>
                <p class="mt-4 text-sm leading-8 text-slate-600">
                    Website ini dibuat untuk membantu proses promosi mobil dan mempercepat komunikasi antara showroom dan calon pembeli.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    <h3 class="text-lg font-bold text-slate-900">Katalog Online</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Calon pelanggan dapat melihat daftar mobil tanpa harus datang langsung ke showroom.
                    </p>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    <h3 class="text-lg font-bold text-slate-900">Simulasi Kredit</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Perkiraan cicilan dapat dihitung langsung dari halaman detail mobil.
                    </p>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    <h3 class="text-lg font-bold text-slate-900">Minat Mobil</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Pengunjung dapat langsung mengirim data minat kepada admin showroom.
                    </p>
                </div>

                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-6">
                    <h3 class="text-lg font-bold text-slate-900">Akses Mudah</h3>
                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Website dapat diakses kapan saja untuk melihat informasi kendaraan yang tersedia.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection