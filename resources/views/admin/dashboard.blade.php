@extends('layouts.admin')

@section('content')
<div class="space-y-8">

    {{-- Statistik --}}
    <section class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Mobil</p>
                    <h3 class="mt-3 text-3xl font-bold text-slate-900">{{ $totalMobil ?? 0 }}</h3>
                    <p class="mt-2 text-xs text-slate-400">Seluruh data mobil tersimpan</p>
                </div>
                <div class="rounded-2xl bg-blue-100 p-3 text-xl">🚗</div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Mobil Tersedia</p>
                    <h3 class="mt-3 text-3xl font-bold text-emerald-600">{{ $mobilTersedia ?? 0 }}</h3>
                    <p class="mt-2 text-xs text-slate-400">Unit siap dijual</p>
                </div>
                <div class="rounded-2xl bg-emerald-100 p-3 text-xl">✅</div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Pelanggan</p>
                    <h3 class="mt-3 text-3xl font-bold text-violet-600">{{ $totalPelanggan ?? 0 }}</h3>
                    <p class="mt-2 text-xs text-slate-400">Pelanggan terdaftar</p>
                </div>
                <div class="rounded-2xl bg-violet-100 p-3 text-xl">👤</div>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-500">Total Penjualan</p>
                    <h3 class="mt-3 text-3xl font-bold text-amber-600">{{ $totalPenjualan ?? 0 }}</h3>
                    <p class="mt-2 text-xs text-slate-400">Transaksi berhasil dicatat</p>
                </div>
                <div class="rounded-2xl bg-amber-100 p-3 text-xl">💰</div>
            </div>
        </div>
    </section>

    {{-- Quick actions --}}
    <section class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <h3 class="text-xl font-bold text-slate-900">Aksi Cepat</h3>
                <p class="mt-1 text-sm text-slate-500">Tambah data penting tanpa buka menu satu per satu.</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.mobil.create') }}"
                   class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
                    + Tambah Mobil
                </a>

                <a href="{{ route('admin.pelanggan.create') }}"
                   class="inline-flex items-center rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700">
                    + Tambah Pelanggan
                </a>

                <a href="{{ route('admin.penjualan.create') }}"
                   class="inline-flex items-center rounded-xl bg-amber-500 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-amber-600">
                    + Tambah Penjualan
                </a>
            </div>
        </div>
    </section>

    {{-- Grid content --}}
    <section class="grid grid-cols-1 gap-8 xl:grid-cols-3">

        {{-- Mobil terbaru --}}
        <div class="xl:col-span-2 rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 overflow-hidden">
            <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
                <div>
                    <h3 class="text-xl font-bold text-slate-900">Data Mobil Terbaru</h3>
                    <p class="text-sm text-slate-500">Ringkasan unit mobil terbaru yang masuk sistem.</p>
                </div>

                <a href="{{ route('admin.mobil.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                    Lihat Semua
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-slate-50 text-slate-600">
                        <tr>
                            <th class="px-6 py-4 text-left font-semibold">No</th>
                            <th class="px-6 py-4 text-left font-semibold">Merek</th>
                            <th class="px-6 py-4 text-left font-semibold">Tipe</th>
                            <th class="px-6 py-4 text-left font-semibold">Tahun</th>
                            <th class="px-6 py-4 text-left font-semibold">Harga</th>
                            <th class="px-6 py-4 text-left font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($mobilTerbaru ?? [] as $index => $mobil)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4">{{ $index + 1 }}</td>
                                <td class="px-6 py-4 font-medium text-slate-800">{{ $mobil->merek }}</td>
                                <td class="px-6 py-4">{{ $mobil->tipe }}</td>
                                <td class="px-6 py-4">{{ $mobil->tahun }}</td>
                                <td class="px-6 py-4">Rp {{ number_format($mobil->harga_jual, 0, ',', '.') }}</td>
                                <td class="px-6 py-4">
                                    @if($mobil->status == 'tersedia')
                                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">
                                            Terjual
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                    Belum ada data mobil.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Ringkasan samping --}}
        <div class="space-y-6">
            <div class="rounded-3xl bg-slate-900 p-6 text-white shadow-sm">
                <p class="text-sm text-slate-300">Ringkasan Sistem</p>
                <h3 class="mt-2 text-2xl font-bold">Dashboard Showroom</h3>
                <p class="mt-3 text-sm leading-6 text-slate-300">
                    Pantau stok mobil, aktivitas pelanggan, dan transaksi penjualan dari satu halaman admin.
                </p>

                <div class="mt-6 grid grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-slate-800 p-4">
                        <p class="text-xs text-slate-400">Stok Ready</p>
                        <p class="mt-1 text-xl font-bold">{{ $mobilTersedia ?? 0 }}</p>
                    </div>
                    <div class="rounded-2xl bg-slate-800 p-4">
                        <p class="text-xs text-slate-400">Transaksi</p>
                        <p class="mt-1 text-xl font-bold">{{ $totalPenjualan ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
                <h3 class="text-lg font-bold text-slate-900">Menu Cepat</h3>
                <div class="mt-4 space-y-3">
                    <a href="{{ route('admin.mobil.index') }}" class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 hover:bg-slate-50">
                        <span class="font-medium text-slate-700">Kelola Mobil</span>
                        <span>→</span>
                    </a>
                    <a href="{{ route('admin.pelanggan.index') }}" class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 hover:bg-slate-50">
                        <span class="font-medium text-slate-700">Kelola Pelanggan</span>
                        <span>→</span>
                    </a>
                    <a href="{{ route('admin.penjualan.index') }}" class="flex items-center justify-between rounded-2xl border border-slate-200 px-4 py-3 hover:bg-slate-50">
                        <span class="font-medium text-slate-700">Kelola Penjualan</span>
                        <span>→</span>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- Transaksi terbaru --}}
    <section class="rounded-3xl bg-white shadow-sm ring-1 ring-slate-200 overflow-hidden">
        <div class="flex items-center justify-between border-b border-slate-200 px-6 py-5">
            <div>
                <h3 class="text-xl font-bold text-slate-900">Transaksi Terbaru</h3>
                <p class="text-sm text-slate-500">Daftar penjualan terbaru yang sudah dicatat admin.</p>
            </div>

            <a href="{{ route('admin.penjualan.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold">Kode</th>
                        <th class="px-6 py-4 text-left font-semibold">Mobil</th>
                        <th class="px-6 py-4 text-left font-semibold">Pelanggan</th>
                        <th class="px-6 py-4 text-left font-semibold">Tanggal</th>
                        <th class="px-6 py-4 text-left font-semibold">Total</th>
                        <th class="px-6 py-4 text-left font-semibold">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($penjualanTerbaru ?? [] as $item)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $item->kode_penjualan }}</td>
                            <td class="px-6 py-4">{{ $item->mobil->merek ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $item->pelanggan->nama ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $item->tanggal_penjualan }}</td>
                            <td class="px-6 py-4">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($item->status == 'selesai')
                                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                        Selesai
                                    </span>
                                @elseif($item->status == 'proses')
                                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">
                                        Proses
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">
                                Belum ada transaksi penjualan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection