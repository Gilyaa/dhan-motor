@extends('layouts.app')

@section('title', 'Detail Lead')

@section('content')
@php
    $namaMobil = trim(($lead->mobil->merek ?? '') . ' ' . ($lead->mobil->tipe ?? ''));
    $hargaMobil = $lead->mobil->harga ?? $lead->mobil->harga_jual ?? null;
@endphp

<div class="min-h-screen bg-slate-50 py-8">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="mb-8 flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-blue-600">Pimpinan</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Detail Lead Pelanggan</h1>
                <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-600">
                    Informasi lengkap calon pelanggan, unit mobil yang diminati, serta status tindak lanjut dari admin showroom.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('pimpinan.lead.index') }}"
                   class="inline-flex items-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200 transition hover:bg-slate-100">
                    Kembali ke Data Lead
                </a>

                <a href="{{ route('pimpinan.dashboard') }}"
                   class="inline-flex items-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Dashboard
                </a>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
            <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm text-slate-500">Status Lead</p>
                <div class="mt-3">
                    @if($lead->status === 'baru')
                        <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-100">
                            Baru
                        </span>
                    @elseif($lead->status === 'diproses')
                        <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-100">
                            Diproses
                        </span>
                    @elseif($lead->status === 'selesai')
                        <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-100">
                            Selesai
                        </span>
                    @else
                        <span class="inline-flex rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 ring-1 ring-rose-100">
                            Ditolak
                        </span>
                    @endif
                </div>
            </div>

            <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm text-slate-500">Tanggal Lead Masuk</p>
                <p class="mt-3 text-lg font-bold text-slate-900">
                    {{ $lead->created_at ? $lead->created_at->format('d M Y H:i') : '-' }}
                </p>
            </div>

            <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
                <p class="text-sm text-slate-500">Tanggal Konversi</p>
                <p class="mt-3 text-lg font-bold text-slate-900">
                    {{ $lead->tanggal_konversi ? \Carbon\Carbon::parse($lead->tanggal_konversi)->format('d M Y H:i') : '-' }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 xl:grid-cols-3">
            <div class="space-y-8 xl:col-span-2">
                <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-slate-200 md:p-8">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-slate-900">Data Calon Pelanggan</h2>
                        <p class="mt-2 text-sm leading-7 text-slate-600">
                            Data ini berasal dari form minat mobil yang diisi oleh calon pelanggan pada halaman publik showroom.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">Nama</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">{{ $lead->nama ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">No HP</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">{{ $lead->no_hp ?? '-' }}</p>
                            @php
                                $rawHp = preg_replace('/[^0-9]/', '', $lead->no_hp ?? '');
                                if (str_starts_with($rawHp, '0')) {
                                    $waNumber = '62' . substr($rawHp, 1);
                                } elseif (str_starts_with($rawHp, '62')) {
                                    $waNumber = $rawHp;
                                } else {
                                    $waNumber = $rawHp ? '62' . $rawHp : null;
                                }
                                $waText = urlencode("Halo " . ($lead->nama ?? 'Bpk/Ibu') . ", saya dari Dhan Motor terkait minat Anda pada unit " . ($namaMobil ?: 'kendaraan') . ".");
                            @endphp
                            @if($waNumber)
                                <div class="mt-3">
                                    <a href="https://wa.me/{{ $waNumber }}?text={{ $waText }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-700">
                                        <span>💬</span> Hubungi via WhatsApp
                                    </a>
                                </div>
                            @endif
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5 md:col-span-2">
                            <p class="text-sm font-semibold text-slate-500">Alamat</p>
                            <p class="mt-2 text-base leading-8 text-slate-700">{{ $lead->alamat ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5 md:col-span-2">
                            <p class="text-sm font-semibold text-slate-500">Catatan</p>
                            <p class="mt-2 text-base leading-8 text-slate-700">
                                {{ $lead->catatan ?: 'Tidak ada catatan tambahan dari calon pelanggan.' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-slate-200 md:p-8">
                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-slate-900">Mobil yang Diminati</h2>
                        <p class="mt-2 text-sm leading-7 text-slate-600">
                            Informasi unit mobil yang dipilih calon pelanggan saat mengirim form minat.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div class="rounded-3xl border border-slate-200 p-5 md:col-span-2">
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
                            <p class="text-sm font-semibold text-slate-500">Tahun</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">{{ $lead->mobil->tahun ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">Warna</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">{{ $lead->mobil->warna ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">Kondisi</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">{{ $lead->mobil->kondisi ?? '-' }}</p>
                        </div>

                        <div class="rounded-3xl border border-slate-200 p-5">
                            <p class="text-sm font-semibold text-slate-500">Status Unit</p>
                            <p class="mt-2 text-lg font-bold text-slate-900">{{ $lead->mobil->status ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="space-y-8">
                <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="text-2xl font-bold text-slate-900">Status Tindak Lanjut</h2>
                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Pimpinan hanya dapat memantau status lead tanpa melakukan perubahan data secara langsung.
                    </p>

                    <div class="mt-6 rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <p class="text-sm font-semibold text-slate-500">Status Saat Ini</p>
                        <div class="mt-3">
                            @if($lead->status === 'baru')
                                <span class="inline-flex rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 ring-1 ring-emerald-100">
                                    Baru
                                </span>
                            @elseif($lead->status === 'diproses')
                                <span class="inline-flex rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700 ring-1 ring-amber-100">
                                    Diproses
                                </span>
                            @elseif($lead->status === 'selesai')
                                <span class="inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700 ring-1 ring-blue-100">
                                    Selesai
                                </span>
                            @else
                                <span class="inline-flex rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700 ring-1 ring-rose-100">
                                    Ditolak
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <p class="text-sm font-semibold text-slate-500">Pelanggan Hasil Konversi</p>
                        <p class="mt-2 text-base font-bold text-slate-900">
                            {{ $lead->pelanggan->nama ?? 'Belum dikonversi menjadi pelanggan' }}
                        </p>
                    </div>
                </div>

                <div class="rounded-[28px] bg-slate-900 p-6 text-white shadow-sm">
                    <h3 class="text-xl font-bold">Catatan Monitoring</h3>
                    <div class="mt-4 space-y-3 text-sm leading-7 text-slate-300">
                        <p>Halaman ini disusun khusus untuk kebutuhan pemantauan pimpinan terhadap perkembangan lead pelanggan.</p>
                        <p>Tidak tersedia aksi edit, ubah status, atau konversi data agar alur kerja admin dan pimpinan tetap terpisah dengan jelas.</p>
                        <p>Data yang tampil tetap dapat digunakan sebagai bahan evaluasi pemasaran dan tindak lanjut penjualan showroom.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection