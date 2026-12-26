@extends('layouts.admin')

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;
@endphp

@section('content')
<div class="space-y-6">
    <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Data Mobil</h1>
            <p class="text-sm text-slate-500">Kelola data mobil showroom dengan mudah.</p>
        </div>

        <a href="{{ route('admin.mobil.create') }}"
           class="inline-flex items-center rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700">
            + Tambah Mobil
        </a>
    </div>

    @if($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('admin.mobil.index') }}"
          class="grid grid-cols-1 gap-4 rounded-3xl bg-white p-4 shadow-sm ring-1 ring-slate-200 md:grid-cols-4">
        <input type="text"
               name="search"
               value="{{ request('search') }}"
               placeholder="Cari merek, tipe, warna..."
               class="rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">

        <select name="status"
                class="rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
            <option value="">Semua Status</option>
            <option value="tersedia" {{ request('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
            <option value="dipesan" {{ request('status') == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
            <option value="terjual" {{ request('status') == 'terjual' ? 'selected' : '' }}>Terjual</option>
        </select>

        <select name="kondisi"
                class="rounded-xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
            <option value="">Semua Kondisi</option>
            <option value="baru" {{ request('kondisi') == 'baru' ? 'selected' : '' }}>Baru</option>
            <option value="bekas" {{ request('kondisi') == 'bekas' ? 'selected' : '' }}>Bekas</option>
        </select>

        <div class="flex gap-2">
            <button type="submit"
                    class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                Filter
            </button>

            <a href="{{ route('admin.mobil.index') }}"
               class="w-full rounded-xl bg-slate-200 px-4 py-3 text-center text-sm font-semibold text-slate-700 hover:bg-slate-300">
                Reset
            </a>
        </div>
    </form>

    <div class="overflow-hidden rounded-3xl bg-white shadow-sm ring-1 ring-slate-200">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">No</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Gambar</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Mobil</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Detail</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Harga</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Status</th>
                        <th class="px-4 py-3 text-left text-xs font-bold uppercase tracking-wide text-slate-500">Deskripsi</th>
                        <th class="px-4 py-3 text-center text-xs font-bold uppercase tracking-wide text-slate-500">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100 bg-white">
                    @forelse($mobils as $index => $mobil)
                        @php
                            $gambarPertama = $mobil->gambars->first();
                        @endphp

                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-4 text-sm text-slate-600">
                                {{ $mobils->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-4">
                                @if($gambarPertama && $gambarPertama->path)
                                    <img src="{{ asset('storage/'.$gambarPertama->path) }}"
                                         alt="{{ $mobil->merek }} {{ $mobil->tipe }}"
                                         class="h-16 w-24 rounded-xl object-cover ring-1 ring-slate-200">

                                    <p class="mt-2 text-xs text-slate-500">
                                        {{ $mobil->gambars->count() }} gambar
                                    </p>
                                @else
                                    <div class="flex h-16 w-24 items-center justify-center rounded-xl bg-slate-100 text-xs text-slate-500 ring-1 ring-slate-200">
                                        Tidak ada
                                    </div>
                                @endif
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-semibold text-slate-900">{{ $mobil->merek }} {{ $mobil->tipe }}</p>
                                <p class="text-sm text-slate-500">Tahun {{ $mobil->tahun }}</p>
                            </td>

                            <td class="px-4 py-4 text-sm leading-6 text-slate-600">
                                <p>Warna: {{ $mobil->warna }}</p>
                                <p>No. Polisi: {{ $mobil->nomor_polisi }}</p>
                                <p>Kondisi: {{ ucfirst($mobil->kondisi) }}</p>
                            </td>

                            <td class="px-4 py-4 text-sm leading-6 text-slate-600">
                                <p>Beli: Rp {{ number_format($mobil->harga_beli, 0, ',', '.') }}</p>
                                <p>Jual: <span class="font-semibold text-slate-900">Rp {{ number_format($mobil->harga_jual, 0, ',', '.') }}</span></p>
                            </td>

                            <td class="px-4 py-4">
                                @php
                                    $statusClass = match($mobil->status) {
                                        'tersedia' => 'bg-green-100 text-green-700',
                                        'dipesan'  => 'bg-yellow-100 text-yellow-700',
                                        'terjual'  => 'bg-red-100 text-red-700',
                                        default    => 'bg-slate-100 text-slate-700',
                                    };
                                @endphp

                                <span class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $statusClass }}">
                                    {{ ucfirst($mobil->status) }}
                                </span>
                            </td>

                            <td class="px-4 py-4 text-sm text-slate-600">
                                {{ $mobil->deskripsi ? Str::limit($mobil->deskripsi, 70) : '-' }}
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('admin.mobil.edit', $mobil->id) }}"
                                       class="rounded-xl bg-amber-500 px-3 py-2 text-xs font-semibold text-white hover:bg-amber-600">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.mobil.destroy', $mobil->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus data mobil ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="rounded-xl bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-sm text-slate-500">
                                Data mobil belum ada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($mobils->hasPages())
            <div class="border-t border-slate-200 px-4 py-4">
                {{ $mobils->links() }}
            </div>
        @endif
    </div>
</div>
@endsection