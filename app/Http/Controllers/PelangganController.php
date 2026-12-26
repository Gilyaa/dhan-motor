<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\Request;

class PelangganController extends Controller
{
    public function index(Request $request)
    {
        $query = Pelanggan::query();

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function ($sub) use ($request) {
                $sub->where('nama', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('no_hp', 'like', '%' . $request->search . '%')
                    ->orWhere('alamat', 'like', '%' . $request->search . '%');
            });
        });

        $pelanggans = $query->latest()->paginate(10)->withQueryString();

        if ($request->routeIs('pimpinan.*')) {
            return view('pimpinan.pelanggan.index', compact('pelanggans'));
        }

        return view('admin.pelanggan.index', compact('pelanggans'));
    }

    public function create()
    {
        return view('admin.pelanggan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        Pelanggan::create([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil ditambahkan');
    }

    public function show(Request $request, int $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);

        if ($request->routeIs('pimpinan.*')) {
            return view('pimpinan.pelanggan.show', compact('pelanggan'));
        }

        return view('admin.pelanggan.show', compact('pelanggan'));
    }

    public function edit(int $id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        return view('admin.pelanggan.edit', compact('pelanggan'));
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->update([
            'nama' => $request->nama,
            'no_hp' => $request->no_hp,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil diupdate');
    }

    public function destroy(int $id)
    {
        $pelanggan = Pelanggan::with('penjualans')->findOrFail($id);

        if ($pelanggan->penjualans()->exists()) {
            return redirect()
                ->route('admin.pelanggan.index')
                ->with('error', 'Pelanggan tidak dapat dihapus karena memiliki riwayat transaksi penjualan.');
        }

        $pelanggan->delete();

        return redirect()->route('admin.pelanggan.index')
            ->with('success', 'Data pelanggan berhasil dihapus');
    }
}