<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\FinanceProvider;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
{
    $query = Mobil::with('gambars')
        ->where('status', 'tersedia')
        ->latest();

    if ($request->filled('q')) {
        $keyword = $request->q;

        $query->where(function ($q) use ($keyword) {
            $q->where('merek', 'like', '%' . $keyword . '%')
              ->orWhere('tipe', 'like', '%' . $keyword . '%')
              ->orWhere('tahun', 'like', '%' . $keyword . '%');
        });
    }

    $mobils = $query->paginate(9)->withQueryString();

    $mobilsTerjual = Mobil::with('gambars')
        ->where('status', 'terjual')
        ->latest()
        ->take(6)
        ->get();

    return view('home', compact('mobils', 'mobilsTerjual'));
}

    public function show(Mobil $mobil)
    {
        $mobil->load('gambars');

        $providers = FinanceProvider::with('rates')->get();

        $dpOptions = [];
        $tenorOptions = [];

        foreach ($providers as $provider) {
            foreach ($provider->rates as $rate) {
                if (!is_null($rate->min_dp_persen)) {
                    $dpOptions[] = (float) $rate->min_dp_persen;
                }

                if (!is_null($rate->tenor_min) && !is_null($rate->tenor_max)) {
                    for ($i = (int) $rate->tenor_min; $i <= (int) $rate->tenor_max; $i += 12) {
                        $tenorOptions[] = $i;
                    }
                }
            }
        }

        $dpOptions = collect($dpOptions)->unique()->sort()->values();
        $tenorOptions = collect($tenorOptions)->unique()->sort()->values();

        return view('public.mobil.show', compact('mobil', 'dpOptions', 'tenorOptions'));
    }
}