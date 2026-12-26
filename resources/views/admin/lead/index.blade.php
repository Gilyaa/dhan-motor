@extends('layouts.admin')

@section('page_title', 'Data Lead')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-emerald-600">Admin</p>
            <h3 class="mt-2 text-2xl font-bold text-slate-900">Manajemen Lead Pelanggan</h3>
            <p class="mt-2 max-w-2xl text-sm leading-7 text-slate-500">
                Halaman ini digunakan untuk melihat lead dari website, memantau status follow up, dan mengelola proses konversi lead menjadi pelanggan.
            </p>
        </div>

        <div>
            <a href="{{ route('admin.dashboard') }}"
               class="inline-flex items-center rounded-2xl bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm ring-1 ring-slate-200 transition hover:bg-slate-100">
                Kembali ke Dashboard
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="rounded-[28px] bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <form method="GET" action="{{ route('admin.lead.index') }}" class="grid grid-cols-1 gap-4 md:grid-cols-4 md:items-end">
            <div class="md:col-span-2">
                <label for="status" class="mb-2 block text-sm font-semibold text-slate-700">Filter Status</label>
                <select name="status" id="status"
                        class="w-full rounded-2xl border border-slate-200 px-4 py-3 text-sm text-slate-700 outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-100">
                    <option value="">Semua Status</option>
                    <option value="baru" {{ request('status') == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>

            <div>
                <button type="submit"
                        class="w-full rounded-2xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-700">
                    Terapkan Filter
                </button>
            </div>

            <div>
                <a href="{{ route('admin.lead.index') }}"
                   class="inline-flex w-full items-center justify-center rounded-2xl bg-slate-100 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-200">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Total Lead Ditampilkan</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ $leads->total() }}</p>
        </div>

        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Lead Baru</p>
            <p class="mt-2 text-3xl font-bold text-emerald-600">
                {{ $leads->where('status', 'baru')->count() }}
            </p>
        </div>

        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Sedang Diproses</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">
                {{ $leads->where('status', 'diproses')->count() }}
            </p>
        </div>

        <div class="rounded-3xl bg-white p-5 shadow-sm ring-1 ring-slate-200">
            <p class="text-sm text-slate-500">Sudah Selesai</p>
            <p class="mt-2 text-3xl font-bold text-blue-600">
                {{ $leads->where('status', 'selesai')->count() }}
            </p>
        </div>
    </div>

    <div class="overflow-hidden rounded-[28px] bg-white shadow-sm ring-1 ring-slate-200">
        <div class="border-b border-slate-200 px-6 py-5">
            <h3 class="text-xl font-bold text-slate-900">Daftar Lead</h3>
            <p class="mt-1 text-sm text-slate-500">Kelola lead pelanggan yang masuk dari form minat mobil website showroom.</p>
        </div>

        @if($leads->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-[0.18em] text-slate-500">No</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Nama</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-[0.18em] text-slate-500">No HP</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Mobil</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Pelanggan</th>
                            <th class="px-6 py-4 text-left text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Tanggal</th>
                            <th class="px-6 py-4 text-center text-xs font-bold uppercase tracking-[0.18em] text-slate-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 bg-white">
                        @foreach($leads as $index => $lead)
                            @php
                                $namaMobil = trim((optional($lead->mobil)->merek ?? '') . ' ' . (optional($lead->mobil)->tipe ?? ''));
                            @endphp
                            <tr class="align-top hover:bg-slate-50/70">
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $leads->firstItem() + $index }}
                                </td>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ $lead->nama }}</p>
                                    <p class="mt-1 text-xs text-slate-500">ID Lead: #{{ $lead->id }}</p>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">
                                    {{ $lead->no_hp }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">
                                    {{ $namaMobil ?: '-' }}
                                </td>
                                <td class="px-6 py-4">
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
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-700">
                                    {{ optional($lead->pelanggan)->nama ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $lead->created_at ? $lead->created_at->format('d M Y H:i') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="{{ route('admin.lead.show', $lead->id) }}"
                                       class="inline-flex items-center rounded-2xl bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-800">
                                        Kelola
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="border-t border-slate-200 px-6 py-4">
                {{ $leads->links() }}
            </div>
        @else
            <div class="px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-100 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6M7 4h10a2 2 0 012 2v12a2 2 0 01-2 2H7a2 2 0 01-2-2V6a2 2 0 012-2z" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">Belum ada data lead</h3>
                <p class="mt-2 text-sm text-slate-500">
                    Lead pelanggan dari website akan muncul di halaman ini setelah calon pelanggan mengirim minat mobil.
                </p>
            </div>
        @endif
    </div>
</div>
@endsection