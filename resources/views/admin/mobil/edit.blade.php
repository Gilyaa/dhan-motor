@extends('layouts.admin')

@php
    use Illuminate\Support\Facades\Storage;
@endphp

@section('content')
<div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Edit Mobil</h1>
        <p class="text-sm text-slate-500">Perbarui data mobil dan galeri gambar.</p>
    </div>

    @if($errors->any())
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.mobil.update', $mobil->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Merek</label>
                <input type="text" name="merek" value="{{ old('merek', $mobil->merek) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Tipe</label>
                <input type="text" name="tipe" value="{{ old('tipe', $mobil->tipe) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Tahun</label>
                <input type="number" name="tahun" value="{{ old('tahun', $mobil->tahun) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Warna</label>
                <input type="text" name="warna" value="{{ old('warna', $mobil->warna) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Nomor Polisi</label>
                <input type="text" name="nomor_polisi" value="{{ old('nomor_polisi', $mobil->nomor_polisi) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Kondisi</label>
                <select name="kondisi" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
                    <option value="">Pilih Kondisi</option>
                    <option value="baru" {{ old('kondisi', $mobil->kondisi) == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="bekas" {{ old('kondisi', $mobil->kondisi) == 'bekas' ? 'selected' : '' }}>Bekas</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Harga Beli</label>
                <input type="number" name="harga_beli" value="{{ old('harga_beli', $mobil->harga_beli) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Harga Jual</label>
                <input type="number" name="harga_jual" value="{{ old('harga_jual', $mobil->harga_jual) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
            <select name="status" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
                <option value="">Pilih Status</option>
                <option value="tersedia" {{ old('status', $mobil->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="dipesan" {{ old('status', $mobil->status) == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                <option value="terjual" {{ old('status', $mobil->status) == 'terjual' ? 'selected' : '' }}>Terjual</option>
            </select>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Deskripsi</label>
            <textarea name="deskripsi" rows="5" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">{{ old('deskripsi', $mobil->deskripsi) }}</textarea>
        </div>

        <div>
            <label class="mb-3 block text-sm font-medium text-slate-700">Gambar Saat Ini</label>

            @if($mobil->gambars->count())
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($mobil->gambars as $gambar)
                        <div class="rounded-2xl border border-slate-200 p-3 shadow-sm">
                            <div class="overflow-hidden rounded-xl bg-slate-100">
                                <img
                                    src="{{ Storage::url($gambar->path) }}"
                                    alt="Gambar Mobil"
                                    class="h-40 w-full object-cover object-center"
                                >
                            </div>

                            <button
                                type="button"
                                onclick="if(confirm('Yakin ingin menghapus gambar ini?')) document.getElementById('hapus-gambar-{{ $gambar->id }}').submit();"
                                class="mt-3 w-full rounded-xl bg-red-600 px-3 py-2 text-xs font-semibold text-white hover:bg-red-700"
                            >
                                Hapus Gambar
                            </button>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl bg-slate-50 px-4 py-4 text-sm text-slate-500">
                    Belum ada gambar untuk mobil ini.
                </div>
            @endif
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Tambah Gambar Baru</label>
            <input type="file" name="gambar[]" multiple accept="image/*" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-blue-500 focus:outline-none">
            <p class="mt-2 text-sm text-slate-500">Upload gambar baru tanpa menghapus gambar lama.</p>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white hover:bg-blue-700">
                Update
            </button>

            <a href="{{ route('admin.mobil.index') }}" class="rounded-xl bg-slate-200 px-6 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-300">
                Kembali
            </a>
        </div>
    </form>

    @foreach($mobil->gambars as $gambar)
        <form id="hapus-gambar-{{ $gambar->id }}" action="{{ route('admin.mobil.gambar.hapus', $gambar->id) }}" method="POST" class="hidden">
            @csrf
            @method('DELETE')
        </form>
    @endforeach
</div>
@endsection