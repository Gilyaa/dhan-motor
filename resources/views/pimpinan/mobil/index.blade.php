@extends('layouts.pimpinan')

@section('page_title', 'Data Mobil')

@section('content')
<div class="space-y-6">
    <div>
        <h3 class="text-2xl font-bold text-slate-900">Data Mobil</h3>
        <p class="text-sm text-slate-500">Daftar mobil yang tersedia di showroom.</p>
    </div>

    <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 text-left">No</th>
                        <th class="px-6 py-4 text-left">Merek</th>
                        <th class="px-6 py-4 text-left">Tipe</th>
                        <th class="px-6 py-4 text-left">Tahun</th>
                        <th class="px-6 py-4 text-left">Harga Jual</th>
                        <th class="px-6 py-4 text-left">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($mobils as $index => $mobil)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">{{ $index + 1 }}</td>
                            <td class="px-6 py-4 font-medium text-slate-800">{{ $mobil->merek }}</td>
                            <td class="px-6 py-4">{{ $mobil->tipe }}</td>
                            <td class="px-6 py-4">{{ $mobil->tahun }}</td>
                            <td class="px-6 py-4">Rp {{ number_format($mobil->harga_jual, 0, ',', '.') }}</td>
                            <td class="px-6 py-4">
                                @if($mobil->status == 'tersedia')
                                    <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">Tersedia</span>
                                @else
                                    <span class="rounded-full bg-rose-100 px-3 py-1 text-xs font-semibold text-rose-700">Terjual</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-10 text-center text-slate-500">Belum ada data mobil.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection