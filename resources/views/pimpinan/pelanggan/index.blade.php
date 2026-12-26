@extends('layouts.pimpinan')

@section('page_title', 'Data Pelanggan')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h3 class="text-2xl font-bold text-slate-900">Data Pelanggan</h3>
            <p class="text-sm text-slate-500">Daftar seluruh data pelanggan showroom.</p>
        </div>

        <form action="{{ route('pimpinan.pelanggan.index') }}" method="GET" class="w-full md:w-auto">
            <div class="flex gap-3">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama, email, no hp, alamat..."
                    class="w-full rounded-2xl border border-slate-300 px-4 py-2.5 text-sm focus:border-emerald-500 focus:outline-none md:w-80"
                >
                <button
                    type="submit"
                    class="rounded-2xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700"
                >
                    Cari
                </button>
            </div>
        </form>
    </div>

    <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-6 py-4 text-left">No</th>
                        <th class="px-6 py-4 text-left">Nama</th>
                        <th class="px-6 py-4 text-left">No HP</th>
                        <th class="px-6 py-4 text-left">Alamat</th>
                        <th class="px-6 py-4 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pelanggans as $index => $pelanggan)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4 text-slate-600">
                                {{ $pelanggans->firstItem() + $index }}
                            </td>
                            <td class="px-6 py-4 font-medium text-slate-800">
                                {{ $pelanggan->nama }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $pelanggan->no_hp }}
                            </td>
                            <td class="px-6 py-4 text-slate-600">
                                {{ $pelanggan->alamat }}
                            </td>
                            <td class="px-6 py-4">
                                <a
                                    href="{{ route('pimpinan.pelanggan.show', $pelanggan->id) }}"
                                    class="inline-flex rounded-xl bg-sky-100 px-3 py-2 text-xs font-semibold text-sky-700 hover:bg-sky-200"
                                >
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                Belum ada data pelanggan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pelanggans->hasPages())
            <div class="border-t border-slate-200 px-6 py-4">
                {{ $pelanggans->links() }}
            </div>
        @endif
    </div>
</div>
@endsection