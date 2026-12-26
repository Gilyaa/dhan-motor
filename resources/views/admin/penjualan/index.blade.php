@extends('layouts.admin')

@section('page_title', 'Data Penjualan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h3 class="text-2xl font-bold text-slate-900">Data Penjualan</h3>
            <p class="text-sm text-slate-500">Kelola transaksi penjualan showroom.</p>
        </div>
        <a href="{{ route('admin.penjualan.create') }}" class="inline-flex items-center justify-center rounded-xl bg-amber-500 px-5 py-3 text-sm font-semibold text-white hover:bg-amber-600">
            + Tambah Penjualan
        </a>
    </div>

    <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 text-left">Kode</th>
                        <th class="px-6 py-4 text-left">Mobil</th>
                        <th class="px-6 py-4 text-left">Pelanggan</th>
                        <th class="px-6 py-4 text-left">Tanggal</th>
                        <th class="px-6 py-4 text-left">Total Harga</th>
                        <th class="px-6 py-4 text-left">Metode</th>
                        <th class="px-6 py-4 text-left">Status</th>
                        <th class="px-6 py-4 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($penjualans as $penjualan)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $penjualan->kode_penjualan }}</td>
                            <td class="px-6 py-4">{{ $penjualan->mobil->merek ?? '-' }} {{ $penjualan->mobil->tipe ?? '' }}</td>
                            <td class="px-6 py-4">{{ $penjualan->pelanggan->nama ?? '-' }}</td>
                            <td class="px-6 py-4">{{ $penjualan->tanggal_penjualan }}</td>
                            <td class="px-6 py-4">Rp {{ number_format($penjualan->total_harga, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">{{ $penjualan->metode_pembayaran }}</td>
                            <td class="px-6 py-4">
                                @if($penjualan->status == 'selesai')
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Selesai</span>
                                @elseif($penjualan->status == 'proses')
                                    <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-700">Proses</span>
                                @else
                                    <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">{{ ucfirst($penjualan->status) }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.penjualan.edit', $penjualan->id) }}" class="rounded-lg bg-amber-500 px-3 py-2 text-xs font-semibold text-white hover:bg-amber-600">
                                        Edit
                                    </a>
                                    <form action="{{ route('admin.penjualan.destroy', $penjualan->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="rounded-lg bg-rose-600 px-3 py-2 text-xs font-semibold text-white hover:bg-rose-700">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-10 text-center text-slate-500">Belum ada data penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection