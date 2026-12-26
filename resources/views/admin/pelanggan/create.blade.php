@extends('layouts.admin')

@section('page_title', 'Tambah Pelanggan')

@section('content')
<div class="max-w-4xl rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-slate-900">Tambah Pelanggan</h3>
        <p class="text-sm text-slate-500">Masukkan data pelanggan baru.</p>
    </div>

    <form action="{{ route('admin.pelanggan.store') }}" method="POST" class="space-y-5">
        @csrf

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Nama</label>
            <input type="text" name="nama" value="{{ old('nama') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-emerald-500 focus:outline-none">
            @error('nama')
                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">No HP</label>
            <input type="text" name="no_hp" value="{{ old('no_hp') }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-emerald-500 focus:outline-none">
            @error('no_hp')
                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Alamat</label>
            <textarea name="alamat" rows="4" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-emerald-500 focus:outline-none">{{ old('alamat') }}</textarea>
            @error('alamat')
                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700">
                Simpan
            </button>
            <a href="{{ route('admin.pelanggan.index') }}" class="rounded-xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-300">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection