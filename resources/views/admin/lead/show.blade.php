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
                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-600">Admin</p>
                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">Kelola Detail Lead</h1>
                <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-600">
                    Tinjau data calon pelanggan, ubah status tindak lanjut, dan konversi lead menjadi pelanggan jika proses berhasil.
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('admin.lead.index') }}"
                   class="inline-flex items-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200 transition hover:bg-slate-100">
                    Kembali ke Data Lead
                </a>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">
                    Dashboard
                </a>
            </div>
        </div>

        @if(session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700">
                <p class="font-semibold">Terdapat kesalahan pada input:</p>
                <ul class="mt-2 list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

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
                            Informasi ini diambil langsung dari form minat mobil yang diisi oleh calon pelanggan pada website publik.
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
                                $waText = urlencode("Halo " . ($lead->nama ?? 'Bpk/Ibu') . ", saya admin Dhan Motor ingin menindaklanjuti minat Anda terhadap unit " . ($namaMobil ?: 'kendaraan') . ". Apakah ada informasi yang ingin ditanyakan?");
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
                            Data mobil ini terhubung langsung dengan unit yang dipilih pelanggan saat mengirim form minat.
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
                    <h2 class="text-2xl font-bold text-slate-900">Ubah Status Lead</h2>
                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Admin dapat memperbarui status tindak lanjut lead sesuai hasil komunikasi dengan calon pelanggan.
                    </p>

                    <form action="{{ route('admin.lead.status', $lead->id) }}" method="POST" class="mt-6 space-y-4">
                        @csrf
                        @method('PATCH')

                        <div>
                            <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">Status Lead</label>
                            <select name="status" id="status"
                                    class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                                <option value="baru" {{ $lead->status == 'baru' ? 'selected' : '' }}>Baru</option>
                                <option value="diproses" {{ $lead->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                                <option value="selesai" {{ $lead->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ $lead->status == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>

                        <button type="submit"
                                class="w-full rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                            Simpan Status
                        </button>
                    </form>
                </div>

                <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-slate-200">
                    <h2 class="text-2xl font-bold text-slate-900">Konversi ke Pelanggan</h2>
                    <p class="mt-2 text-sm leading-7 text-slate-600">
                        Jika calon pelanggan sudah valid dan siap masuk data pelanggan showroom, lakukan konversi dari lead ini.
                    </p>

                    <div class="mt-4 rounded-3xl bg-slate-50 p-5 ring-1 ring-slate-200">
                        <p class="text-sm font-semibold text-slate-500">Status Konversi</p>
                        <p class="mt-2 text-base font-bold text-slate-900">
                            {{ $lead->pelanggan->nama ?? 'Belum dikonversi menjadi pelanggan' }}
                        </p>
                    </div>

                    @if(!$lead->pelanggan_id)
                        <form action="{{ route('admin.lead.convert', $lead->id) }}" method="POST" class="mt-5"
                              onsubmit="return confirm('Yakin ingin mengonversi lead ini menjadi pelanggan?')">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-2xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                                Konversi Menjadi Pelanggan
                            </button>
                        </form>
                    @else
                        <div class="mt-5 rounded-2xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm font-medium text-blue-700">
                            Lead ini sudah dikonversi menjadi pelanggan.
                        </div>
                    @endif
                </div>

                <div class="rounded-[28px] bg-slate-900 p-6 text-white shadow-sm">
                    <h3 class="text-xl font-bold">Catatan Admin</h3>
                    <div class="mt-4 space-y-3 text-sm leading-7 text-slate-300">
                        <p>Gunakan perubahan status untuk menandai progres follow up calon pelanggan.</p>
                        <p>Konversi pelanggan sebaiknya dilakukan setelah data calon pelanggan dipastikan valid dan tindak lanjut berhasil.</p>
                        <p>Pemisahan lead dan pelanggan membantu alur kerja showroom tetap rapi dan mudah dipantau.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection