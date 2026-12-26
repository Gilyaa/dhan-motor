@extends('layouts.pimpinan')

@section('page_title', 'Detail Pelanggan')

@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-2xl font-bold text-slate-900">Detail Pelanggan</h3>
            <p class="text-sm text-slate-500">Informasi lengkap data pelanggan.</p>
        </div>

        <a
            href="{{ route('pimpinan.pelanggan.index') }}"
            class="rounded-2xl bg-slate-200 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-300"
        >
            Kembali
        </a>
    </div>

    <div class="rounded-3xl bg-white p-6 shadow-sm ring-1 ring-slate-200">
        <dl class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-slate-500">Nama</dt>
                <dd class="mt-2 text-base font-semibold text-slate-900">{{ $pelanggan->nama }}</dd>
            </div>

            <div>
                <dt class="text-sm font-medium text-slate-500">No HP</dt>
                <dd class="mt-2 text-base text-slate-800">{{ $pelanggan->no_hp }}</dd>
            </div>

            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-slate-500">Alamat</dt>
                <dd class="mt-2 text-base text-slate-800">{{ $pelanggan->alamat }}</dd>
            </div>

            @if(!empty($pelanggan->email))
                <div>
                    <dt class="text-sm font-medium text-slate-500">Email</dt>
                    <dd class="mt-2 text-base text-slate-800">{{ $pelanggan->email }}</dd>
                </div>
            @endif
        </dl>
    </div>
</div>
@endsection