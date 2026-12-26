<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FinanceProvider;
use App\Models\FinanceRate;

class FinanceRateSeeder extends Seeder
{
    public function run(): void
    {
        $muf = FinanceProvider::where('name', 'MUF')->first();
        $oto = FinanceProvider::where('name', 'OTO')->first();
        $bsi = FinanceProvider::where('name', 'BSI OTO')->first();

        $rates = [
            [
                'provider_id' => $muf?->id,
                'nama_paket' => 'MUF Reguler 20%',
                'min_dp_persen' => 20,
                'tenor_min' => 12,
                'tenor_max' => 60,
                'rate_flat' => 8.5,
                'margin_syariah' => null,
                'admin_fee' => 1500000,
                'asuransi' => 2500000,
            ],
            [
                'provider_id' => $muf?->id,
                'nama_paket' => 'MUF Reguler 30%',
                'min_dp_persen' => 30,
                'tenor_min' => 12,
                'tenor_max' => 60,
                'rate_flat' => 7.8,
                'margin_syariah' => null,
                'admin_fee' => 1500000,
                'asuransi' => 2500000,
            ],
            [
                'provider_id' => $oto?->id,
                'nama_paket' => 'OTO Standard 20%',
                'min_dp_persen' => 20,
                'tenor_min' => 12,
                'tenor_max' => 48,
                'rate_flat' => 8.9,
                'margin_syariah' => null,
                'admin_fee' => 1400000,
                'asuransi' => 2300000,
            ],
            [
                'provider_id' => $oto?->id,
                'nama_paket' => 'OTO Standard 25%',
                'min_dp_persen' => 25,
                'tenor_min' => 12,
                'tenor_max' => 60,
                'rate_flat' => 8.2,
                'margin_syariah' => null,
                'admin_fee' => 1400000,
                'asuransi' => 2300000,
            ],
            [
                'provider_id' => $bsi?->id,
                'nama_paket' => 'BSI OTO Syariah 20%',
                'min_dp_persen' => 20,
                'tenor_min' => 12,
                'tenor_max' => 60,
                'rate_flat' => null,
                'margin_syariah' => 9.0,
                'admin_fee' => 1300000,
                'asuransi' => 2200000,
            ],
            [
                'provider_id' => $bsi?->id,
                'nama_paket' => 'BSI OTO Syariah 30%',
                'min_dp_persen' => 30,
                'tenor_min' => 12,
                'tenor_max' => 60,
                'rate_flat' => null,
                'margin_syariah' => 8.3,
                'admin_fee' => 1300000,
                'asuransi' => 2200000,
            ],
        ];

        foreach ($rates as $rate) {
            if (!$rate['provider_id']) {
                continue;
            }

            FinanceRate::updateOrCreate(
                [
                    'provider_id' => $rate['provider_id'],
                    'nama_paket' => $rate['nama_paket'],
                ],
                [
                    'min_dp_persen' => $rate['min_dp_persen'],
                    'tenor_min' => $rate['tenor_min'],
                    'tenor_max' => $rate['tenor_max'],
                    'rate_flat' => $rate['rate_flat'],
                    'margin_syariah' => $rate['margin_syariah'],
                    'admin_fee' => $rate['admin_fee'],
                    'asuransi' => $rate['asuransi'],
                ]
            );
        }
    }
}