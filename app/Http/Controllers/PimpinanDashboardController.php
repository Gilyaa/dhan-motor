<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Penjualan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;

class PimpinanDashboardController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date|before_or_equal:end_date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $penjualanQuery = Penjualan::query();

        if ($startDate && $endDate) {
            $penjualanQuery->whereBetween('tanggal_penjualan', [$startDate, $endDate]);
        }

        $totalMobil = Mobil::count();
        $totalPenjualan = (clone $penjualanQuery)->count();
        $totalOmzet = (clone $penjualanQuery)->sum('total_harga');

        $mobilTerbaru = Mobil::latest()->take(5)->get();

        $penjualanTerbaru = (clone $penjualanQuery)
            ->with(['mobil', 'pelanggan'])
            ->latest()
            ->take(5)
            ->get();

        $penjualanPerBulan = (clone $penjualanQuery)
            ->select(
                DB::raw('MONTH(tanggal_penjualan) as bulan'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy(DB::raw('MONTH(tanggal_penjualan)'))
            ->orderBy(DB::raw('MONTH(tanggal_penjualan)'))
            ->get();

        $statusPenjualan = (clone $penjualanQuery)
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $penjualanPerMerek = (clone $penjualanQuery)
            ->join('mobils', 'penjualans.mobil_id', '=', 'mobils.id')
            ->select('mobils.merek', DB::raw('COUNT(penjualans.id) as total'))
            ->groupBy('mobils.merek')
            ->orderByDesc('total')
            ->get();

        return view('pimpinan.dashboard', compact(
            'totalMobil',
            'totalPenjualan',
            'totalOmzet',
            'mobilTerbaru',
            'penjualanTerbaru',
            'penjualanPerBulan',
            'statusPenjualan',
            'penjualanPerMerek',
            'startDate',
            'endDate'
        ));
    }

    public function exportPdf(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date|before_or_equal:end_date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $penjualanQuery = Penjualan::query();

        if ($startDate && $endDate) {
            $penjualanQuery->whereBetween('tanggal_penjualan', [$startDate, $endDate]);
        }

        $totalMobil = Mobil::count();
        $totalPenjualan = (clone $penjualanQuery)->count();
        $totalOmzet = (clone $penjualanQuery)->sum('total_harga');

        $mobilTerbaru = Mobil::latest()->take(10)->get();

        $penjualanTerbaru = (clone $penjualanQuery)
            ->with(['mobil', 'pelanggan'])
            ->latest()
            ->take(10)
            ->get();

        $pdf = Pdf::loadView('pimpinan.laporan-pdf', compact(
            'totalMobil',
            'totalPenjualan',
            'totalOmzet',
            'mobilTerbaru',
            'penjualanTerbaru',
            'startDate',
            'endDate'
        ))->setPaper('a4', 'portrait');

        return $pdf->download('laporan-pimpinan.pdf');
    }

    public function exportCsv(Request $request)
    {
        $request->validate([
            'start_date' => 'nullable|date|before_or_equal:end_date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $penjualanQuery = Penjualan::with(['mobil', 'pelanggan'])->latest('tanggal_penjualan');

        if ($startDate && $endDate) {
            $penjualanQuery->whereBetween('tanggal_penjualan', [$startDate, $endDate]);
        }

        $penjualans = $penjualanQuery->get();

        $filename = 'laporan-penjualan-' . date('Ymd_His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($penjualans) {
            $file = fopen('php://output', 'w');
            // Menambahkan UTF-8 BOM agar kompatibel dibuka di Microsoft Excel
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'No',
                'Kode Penjualan',
                'Tanggal',
                'Pelanggan',
                'No HP',
                'Mobil (Merek & Tipe)',
                'Tahun',
                'Plat Nomor',
                'Harga Jual (Rp)',
                'Total Harga (Rp)',
                'Metode Pembayaran',
                'Status',
            ]);

            foreach ($penjualans as $index => $p) {
                fputcsv($file, [
                    $index + 1,
                    $p->kode_penjualan,
                    $p->tanggal_penjualan,
                    $p->pelanggan->nama ?? '-',
                    $p->pelanggan->no_hp ?? '-',
                    trim(($p->mobil->merek ?? '') . ' ' . ($p->mobil->tipe ?? '')),
                    $p->mobil->tahun ?? '-',
                    $p->mobil->nomor_polisi ?? '-',
                    $p->harga_jual,
                    $p->total_harga,
                    $p->metode_pembayaran,
                    ucfirst($p->status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}