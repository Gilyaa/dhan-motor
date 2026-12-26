@extends('layouts.admin')

@section('content')
<div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Tambah Mobil</h1>
        <p class="text-sm text-slate-500">Masukkan data mobil baru ke showroom.</p>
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

    <form action="{{ route('admin.mobil.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Merek</label>
                <input type="text" name="merek" value="{{ old('merek') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Tipe</label>
                <input type="text" name="tipe" value="{{ old('tipe') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Tahun</label>
                <input type="number" name="tahun" value="{{ old('tahun') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Warna</label>
                <input type="text" name="warna" value="{{ old('warna') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Nomor Polisi</label>
                <input type="text" name="nomor_polisi" value="{{ old('nomor_polisi') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Kondisi</label>
                <select name="kondisi" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                    <option value="">Pilih Kondisi</option>
                    <option value="baru" {{ old('kondisi') == 'baru' ? 'selected' : '' }}>Baru</option>
                    <option value="bekas" {{ old('kondisi') == 'bekas' ? 'selected' : '' }}>Bekas</option>
                </select>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Harga Beli</label>
                <input type="number" name="harga_beli" value="{{ old('harga_beli') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-slate-700">Harga Jual</label>
                <input type="number" name="harga_jual" value="{{ old('harga_jual') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            </div>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Status</label>
            <select name="status" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
                <option value="">Pilih Status</option>
                <option value="tersedia" {{ old('status') == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="dipesan" {{ old('status') == 'dipesan' ? 'selected' : '' }}>Dipesan</option>
                <option value="terjual" {{ old('status') == 'terjual' ? 'selected' : '' }}>Terjual</option>
            </select>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Deskripsi</label>
            <textarea name="deskripsi" rows="5" class="w-full rounded-2xl border border-slate-300 px-4 py-3" placeholder="Masukkan deskripsi mobil...">{{ old('deskripsi') }}</textarea>
        </div>

        <div>
            <label class="mb-2 block text-sm font-medium text-slate-700">Gambar Mobil</label>
            <input type="file" name="gambar[]" multiple accept="image/*" class="w-full rounded-2xl border border-slate-300 px-4 py-3">
            <p class="mt-2 text-sm text-slate-500">Bisa pilih lebih dari satu gambar.</p>
        </div>

        <div class="flex gap-3">
            <button type="submit" class="rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white">
                Simpan
            </button>

            <a href="{{ route('admin.mobil.index') }}"
               class="rounded-xl bg-slate-200 px-6 py-3 text-sm font-semibold text-slate-700">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection