<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
{
    $query = Penjualan::with(['mobil', 'pelanggan']);

    $query->when($request->search, function ($q) use ($request) {
        $search = $request->search;

        $q->where(function ($sub) use ($search) {
            $sub->where('kode_penjualan', 'like', '%' . $search . '%')
                ->orWhere('tanggal_penjualan', 'like', '%' . $search . '%')
                ->orWhere('status', 'like', '%' . $search . '%')
                ->orWhere('metode_pembayaran', 'like', '%' . $search . '%');
        })
        ->orWhereHas('mobil', function ($mobilQuery) use ($search) {
            $mobilQuery->where('merek', 'like', '%' . $search . '%')
                       ->orWhere('tipe', 'like', '%' . $search . '%');
        })
        ->orWhereHas('pelanggan', function ($pelangganQuery) use ($search) {
            $pelangganQuery->where('nama', 'like', '%' . $search . '%');
        });
    });

    $query->when($request->status, function ($q) use ($request) {
        $q->where('status', $request->status);
    });

    $penjualans = $query->latest()->paginate(10)->withQueryString();

    $user = Auth::user();

    if ($user && $user->role === 'pimpinan') {
        return view('pimpinan.penjualan.index', compact('penjualans'));
    }

    return view('admin.penjualan.index', compact('penjualans'));
}

    public function create()
    {
        $mobils = Mobil::where('status', 'tersedia')->latest()->get();
        $pelanggans = Pelanggan::latest()->get();

        return view('admin.penjualan.create', compact('mobils', 'pelanggans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_penjualan' => 'required|date',
            'total_harga' => 'required|numeric',
            'metode_pembayaran' => 'required|string|max:100',
            'status' => 'required|in:proses,selesai,batal',
        ]);

        DB::transaction(function () use ($request) {
            $lastId = Penjualan::max('id') ?? 0;
            $nextId = $lastId + 1;
            $kodePenjualan = 'PJ-' . date('Ymd') . '-' . str_pad($nextId, 3, '0', STR_PAD_LEFT);

            $mobil = Mobil::findOrFail($request->mobil_id);

            $penjualan = new Penjualan();
            $penjualan->kode_penjualan = $kodePenjualan;
            $penjualan->user_id = Auth::id();
            $penjualan->mobil_id = $request->mobil_id;
            $penjualan->pelanggan_id = $request->pelanggan_id;
            $penjualan->tanggal_penjualan = $request->tanggal_penjualan;
            $penjualan->harga_jual = $mobil->harga_jual;
            $penjualan->total_harga = $request->total_harga;
            $penjualan->metode_pembayaran = $request->metode_pembayaran;
            $penjualan->status = $request->status;
            $penjualan->save();

            $mobil->status = ($request->status === 'batal') ? 'tersedia' : 'terjual';
            $mobil->save();
        });

        return redirect()->route('admin.penjualan.index')->with('success', 'Data penjualan berhasil ditambahkan');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(int $id)
    {
        $penjualan = Penjualan::findOrFail($id);
        $mobils = Mobil::latest()->get();
        $pelanggans = Pelanggan::latest()->get();

        return view('admin.penjualan.edit', compact('penjualan', 'mobils', 'pelanggans'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'mobil_id' => 'required|exists:mobils,id',
            'pelanggan_id' => 'required|exists:pelanggans,id',
            'tanggal_penjualan' => 'required|date',
            'total_harga' => 'required|numeric',
            'metode_pembayaran' => 'required|string|max:100',
            'status' => 'required|in:proses,selesai,batal',
        ]);

        DB::transaction(function () use ($request, $id) {
            $penjualan = Penjualan::findOrFail($id);
            $mobilLama = Mobil::find($penjualan->mobil_id);

            if ($mobilLama && $mobilLama->id != $request->mobil_id) {
                $mobilLama->status = 'tersedia';
                $mobilLama->save();
            }

            $mobilBaru = Mobil::findOrFail($request->mobil_id);

            $penjualan->user_id = Auth::id();
            $penjualan->mobil_id = $request->mobil_id;
            $penjualan->pelanggan_id = $request->pelanggan_id;
            $penjualan->tanggal_penjualan = $request->tanggal_penjualan;
            $penjualan->harga_jual = $mobilBaru->harga_jual;
            $penjualan->total_harga = $request->total_harga;
            $penjualan->metode_pembayaran = $request->metode_pembayaran;
            $penjualan->status = $request->status;
            $penjualan->save();

            $mobilBaru->status = ($request->status === 'batal') ? 'tersedia' : 'terjual';
            $mobilBaru->save();
        });

        return redirect()->route('admin.penjualan.index')->with('success', 'Data penjualan berhasil diupdate');
    }

    public function destroy(int $id)
    {
        DB::transaction(function () use ($id) {
            $penjualan = Penjualan::findOrFail($id);

            $mobil = Mobil::find($penjualan->mobil_id);
            if ($mobil) {
                $mobil->status = 'tersedia';
                $mobil->save();
            }

            $penjualan->delete();
        });

        return redirect()->route('admin.penjualan.index')->with('success', 'Data penjualan berhasil dihapus');
    }
}