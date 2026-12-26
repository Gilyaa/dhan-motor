<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Pelanggan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeadAdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::with(['mobil', 'pelanggan'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $leads = $query->paginate(10)->withQueryString();

        return view($this->getLeadView('index'), compact('leads'));
    }

    public function show(Lead $lead)
    {
        $lead->load(['mobil', 'pelanggan']);

        return view($this->getLeadView('show'), compact('lead'));
    }

    public function updateStatus(Request $request, Lead $lead)
    {
        $request->validate([
            'status' => 'required|in:baru,diproses,selesai,ditolak',
        ]);

        $lead->update([
            'status' => $request->status,
        ]);

        return redirect()
            ->route('admin.lead.show', $lead->id)
            ->with('success', 'Status lead berhasil diperbarui.');
    }

    public function convertToPelanggan(Lead $lead)
    {
        if ($lead->pelanggan_id) {
            return redirect()
                ->route('admin.lead.show', $lead->id)
                ->with('success', 'Lead ini sudah pernah dikonversi menjadi pelanggan.');
        }

        DB::transaction(function () use ($lead) {
            $pelanggan = Pelanggan::create([
                'nama' => $lead->nama,
                'no_hp' => $lead->no_hp,
                'alamat' => $lead->alamat,
            ]);

            $lead->update([
                'pelanggan_id' => $pelanggan->id,
                'status' => 'selesai',
                'tanggal_konversi' => now(),
            ]);
        });

        return redirect()
            ->route('admin.lead.show', $lead->id)
            ->with('success', 'Lead berhasil dikonversi menjadi pelanggan.');
    }

    private function getLeadView(string $page): string
    {
        $prefix = auth()->user()->role === 'pimpinan' ? 'pimpinan' : 'admin';

        return $prefix . '.lead.' . $page;
    }
}