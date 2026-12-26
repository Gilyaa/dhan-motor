@extends('layouts.admin')

@section('page_title', 'Edit Penjualan')

@section('content')
<div class="max-w-5xl rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-slate-900">Edit Penjualan</h3>
        <p class="text-sm text-slate-500">Perbarui transaksi penjualan.</p>
    </div>

    <form action="{{ route('admin.penjualan.update', $penjualan->id) }}" method="POST" class="grid grid-cols-1 gap-5 md:grid-cols-2">
        @csrf
        @method('PUT')

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Mobil</label>
            <select name="mobil_id" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:outline-none">
                @foreach($mobils as $mobil)
                    <option value="{{ $mobil->id }}" {{ old('mobil_id', $penjualan->mobil_id) == $mobil->id ? 'selected' : '' }}>
                        {{ $mobil->merek }} - {{ $mobil->tipe }}
                    </option>
                @endforeach
            </select>
            @error('mobil_id')
                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Pelanggan</label>
            <select name="pelanggan_id" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:outline-none">
                @foreach($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id }}" {{ old('pelanggan_id', $penjualan->pelanggan_id) == $pelanggan->id ? 'selected' : '' }}>
                        {{ $pelanggan->nama }}
                    </option>
                @endforeach
            </select>
            @error('pelanggan_id')
                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Tanggal Penjualan</label>
            <input type="date" name="tanggal_penjualan" value="{{ old('tanggal_penjualan', $penjualan->tanggal_penjualan) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:outline-none">
            @error('tanggal_penjualan')
                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Total Harga</label>
            <input type="number" name="total_harga" value="{{ old('total_harga', $penjualan->total_harga) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:outline-none">
            @error('total_harga')
                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Metode Pembayaran</label>
            <input type="text" name="metode_pembayaran" value="{{ old('metode_pembayaran', $penjualan->metode_pembayaran) }}" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:outline-none">
            @error('metode_pembayaran')
                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-2 block text-sm font-semibold text-slate-700">Status</label>
            <select name="status" class="w-full rounded-2xl border border-slate-300 px-4 py-3 focus:border-amber-500 focus:outline-none">
                <option value="proses" {{ old('status', $penjualan->status) == 'proses' ? 'selected' : '' }}>Proses</option>
                <option value="selesai" {{ old('status', $penjualan->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                <option value="batal" {{ old('status', $penjualan->status) == 'batal' ? 'selected' : '' }}>Batal</option>
            </select>
            @error('status')
                <p class="mt-1 text-sm text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="md:col-span-2 flex flex-wrap gap-3">
            <button type="submit" class="rounded-xl bg-amber-500 px-5 py-3 text-sm font-semibold text-white hover:bg-amber-600">
                Update
            </button>
            <a href="{{ route('admin.penjualan.index') }}" class="rounded-xl bg-slate-200 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-300">
                Kembali
            </a>
        </div>
    </form>
</div>
@endsection