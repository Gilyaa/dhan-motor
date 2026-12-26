<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\MobilGambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MobilController extends Controller
{
    public function index(Request $request)
    {
        $query = Mobil::with('gambars');

        $query->when($request->search, function ($q) use ($request) {
            $q->where(function ($sub) use ($request) {
                $sub->where('merek', 'like', '%' . $request->search . '%')
                    ->orWhere('tipe', 'like', '%' . $request->search . '%')
                    ->orWhere('tahun', 'like', '%' . $request->search . '%')
                    ->orWhere('warna', 'like', '%' . $request->search . '%')
                    ->orWhere('nomor_polisi', 'like', '%' . $request->search . '%');
            });
        });

        $query->when($request->status, function ($q) use ($request) {
            $q->where('status', $request->status);
        });

        $query->when($request->kondisi, function ($q) use ($request) {
            $q->where('kondisi', $request->kondisi);
        });

        $mobils = $query->latest()->paginate(10)->withQueryString();

        $user = Auth::user();

        if ($user && $user->role === 'pimpinan') {
            return view('pimpinan.mobil.index', compact('mobils'));
        }

        return view('admin.mobil.index', compact('mobils'));
    }

    public function create()
    {
        return view('admin.mobil.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'merek' => 'required|string|max:100',
            'tipe' => 'required|string|max:100',
            'tahun' => 'required|integer',
            'warna' => 'required|string|max:50',
            'nomor_polisi' => 'required|string|max:20|unique:mobils,nomor_polisi',
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'status' => 'required|in:tersedia,dipesan,terjual',
            'kondisi' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|array',
            'gambar.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $mobil = Mobil::create([
            'merek' => $request->merek,
            'tipe' => $request->tipe,
            'tahun' => $request->tahun,
            'warna' => $request->warna,
            'nomor_polisi' => $request->nomor_polisi,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'status' => $request->status,
            'kondisi' => $request->kondisi,
            'deskripsi' => $request->deskripsi,
        ]);

        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                $namaFile = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $path = $file->storeAs('mobil', $namaFile, 'public');
                MobilGambar::create([
                    'mobil_id' => $mobil->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('admin.mobil.index')->with('success', 'Data mobil berhasil ditambahkan');
    }

    public function show($id)
    {
        $mobil = Mobil::with('gambars')->findOrFail($id);
        return view('admin.mobil.show', compact('mobil'));
    }

    public function edit($id)
    {
        $mobil = Mobil::with('gambars')->findOrFail($id);
        return view('admin.mobil.edit', compact('mobil'));
    }

    public function update(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);

        $request->validate([
            'merek' => 'required|string|max:100',
            'tipe' => 'required|string|max:100',
            'tahun' => 'required|integer',
            'warna' => 'required|string|max:50',
            'nomor_polisi' => ['required', 'string', 'max:20', Rule::unique('mobils', 'nomor_polisi')->ignore($mobil->id)],
            'harga_beli' => 'required|numeric',
            'harga_jual' => 'required|numeric',
            'status' => 'required|in:tersedia,dipesan,terjual',
            'kondisi' => 'required|string|max:50',
            'deskripsi' => 'nullable|string',
            'gambar' => 'nullable|array',
            'gambar.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $mobil->update([
            'merek' => $request->merek,
            'tipe' => $request->tipe,
            'tahun' => $request->tahun,
            'warna' => $request->warna,
            'nomor_polisi' => $request->nomor_polisi,
            'harga_beli' => $request->harga_beli,
            'harga_jual' => $request->harga_jual,
            'status' => $request->status,
            'kondisi' => $request->kondisi,
            'deskripsi' => $request->deskripsi,
        ]);

        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                $namaFile = time().'_'.uniqid().'.'.$file->getClientOriginalExtension();
                $path = $file->storeAs('mobil', $namaFile, 'public');
                MobilGambar::create([
                    'mobil_id' => $mobil->id,
                    'path' => $path,
                ]);
            }
        }

        return redirect()->route('admin.mobil.index')->with('success', 'Data mobil berhasil diperbarui');
    }

    public function destroy($id)
    {
        $mobil = Mobil::with(['gambars', 'penjualans'])->findOrFail($id);

        if ($mobil->penjualans()->exists() || $mobil->status === 'terjual') {
            return redirect()
                ->route('admin.mobil.index')
                ->with('error', 'Mobil tidak dapat dihapus karena sudah memiliki riwayat transaksi penjualan.');
        }

        foreach ($mobil->gambars as $gambar) {
            $this->deleteImageFile($gambar->path);
            $gambar->delete();
        }

        $mobil->delete();

        return redirect()->route('admin.mobil.index')->with('success', 'Data mobil berhasil dihapus');
    }

    public function hapusGambar($id)
    {
        $gambar = MobilGambar::findOrFail($id);

        $this->deleteImageFile($gambar->path);
        $gambar->delete();

        return back()->with('success', 'Gambar berhasil dihapus');
    }

    public function hapusBanyakGambar(Request $request)
    {
        $ids = $request->ids ?? [];

        $gambars = MobilGambar::whereIn('id', $ids)->get();

        foreach ($gambars as $gambar) {
            $this->deleteImageFile($gambar->path);
            $gambar->delete();
        }

        return back()->with('success', 'Gambar terpilih berhasil dihapus');
    }

    private function deleteImageFile(?string $path): void
    {
        if (empty($path)) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }

        $filePath = public_path('storage/' . $path);
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }
}
