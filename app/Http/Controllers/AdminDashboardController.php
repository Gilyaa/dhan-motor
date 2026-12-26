<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\Pelanggan;
use App\Models\Penjualan;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalMobil = Mobil::count();
        $mobilTersedia = Mobil::where('status', 'tersedia')->count();
        $totalPelanggan = Pelanggan::count();
        $totalPenjualan = Penjualan::count();

        $mobilTerbaru = Mobil::latest()->take(5)->get();
        $penjualanTerbaru = Penjualan::with(['mobil', 'pelanggan'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalMobil',
            'mobilTersedia',
            'totalPelanggan',
            'totalPenjualan',
            'mobilTerbaru',
            'penjualanTerbaru'
        ));
    }
}