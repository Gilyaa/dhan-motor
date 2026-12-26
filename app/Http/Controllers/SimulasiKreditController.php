<?php

namespace App\Http\Controllers;

use App\Models\Mobil;
use App\Models\FinanceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class SimulasiKreditController extends Controller
{
    public function hitung(Request $request, $id)
    {
        $mobil = Mobil::findOrFail($id);

        $providers = FinanceProvider::with('rates')->get();

        $availableDp = [];
        $availableTenor = [];

        foreach ($providers as $provider) {
            foreach ($provider->rates as $rate) {
                if (!is_null($rate->min_dp_persen)) {
                    $availableDp[] = (string) ((float) $rate->min_dp_persen);
                }

                if (!is_null($rate->tenor_min) && !is_null($rate->tenor_max)) {
                    for ($i = (int) $rate->tenor_min; $i <= (int) $rate->tenor_max; $i += 12) {
                        $availableTenor[] = (string) $i;
                    }
                }
            }
        }

        $availableDp = array_values(array_unique($availableDp));
        sort($availableDp, SORT_NUMERIC);

        $availableTenor = array_values(array_unique($availableTenor));
        sort($availableTenor, SORT_NUMERIC);

        $validator = Validator::make($request->all(), [
            'dp_persen' => 'required',
            'tenor_bulan' => 'required',
        ]);

        $validator->after(function ($validator) use ($request, $availableDp, $availableTenor) {
            if (!in_array((string) $request->dp_persen, $availableDp, true)) {
                $validator->errors()->add('dp_persen', 'Pilihan DP tidak tersedia.');
            }

            if (!in_array((string) $request->tenor_bulan, $availableTenor, true)) {
                $validator->errors()->add('tenor_bulan', 'Pilihan tenor tidak tersedia.');
            }
        });

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator, 'simulasi')
                ->withInput();
        }

        $hargaMobil = (float) ($mobil->harga_jual ?? 0);
        $dpPersen = (float) $request->dp_persen;
        $tenorBulan = (int) $request->tenor_bulan;

        if ($hargaMobil <= 0) {
            return redirect()
                ->back()
                ->with('error_simulasi', 'Harga mobil tidak valid untuk disimulasikan.')
                ->withInput();
        }

        $dpNominal = $hargaMobil * ($dpPersen / 100);
        $pokokPembiayaan = $hargaMobil - $dpNominal;

        $hasilSimulasi = [];

        foreach ($providers as $provider) {
            $rate = $provider->rates
                ->filter(function ($item) use ($dpPersen, $tenorBulan) {
                    return (float) $item->min_dp_persen <= $dpPersen
                        && (int) $item->tenor_min <= $tenorBulan
                        && (int) $item->tenor_max >= $tenorBulan;
                })
                ->sortByDesc('min_dp_persen')
                ->first();

            if (!$rate) {
                continue;
            }

            $persentase = $provider->jenis === 'syariah'
                ? (float) ($rate->margin_syariah ?? 0)
                : (float) ($rate->rate_flat ?? 0);

            $biayaPersen = ($pokokPembiayaan * ($persentase / 100)) * ($tenorBulan / 12);
            $adminFee = (float) ($rate->admin_fee ?? 0);
            $asuransi = (float) ($rate->asuransi ?? 0);
            $totalPembiayaan = $pokokPembiayaan + $biayaPersen + $adminFee + $asuransi;
            $cicilanPerBulan = $tenorBulan > 0 ? ($totalPembiayaan / $tenorBulan) : 0;

            $hasilSimulasi[] = [
                'provider' => $provider->nama,
                'jenis' => $provider->jenis,
                'nama_paket' => $rate->nama_paket ?? '-',
                'tenor_bulan' => $tenorBulan,
                'dp_persen' => $dpPersen,
                'dp_nominal' => $dpNominal,
                'harga_mobil' => $hargaMobil,
                'pokok_pembiayaan' => $pokokPembiayaan,
                'persentase' => $persentase,
                'biaya_persentase' => $biayaPersen,
                'admin_fee' => $adminFee,
                'asuransi' => $asuransi,
                'total_pembiayaan' => $totalPembiayaan,
                'cicilan_per_bulan' => $cicilanPerBulan,
                'label_biaya' => $provider->jenis === 'syariah' ? 'Margin' : 'Bunga',
            ];
        }

        if (empty($hasilSimulasi)) {
            return redirect()
                ->back()
                ->with('error_simulasi', 'Tidak ada paket pembiayaan yang cocok dengan DP dan tenor yang dipilih.')
                ->withInput();
        }

        return redirect()
            ->back()
            ->withInput()
            ->with('hasil_simulasi', $hasilSimulasi);
    }
}