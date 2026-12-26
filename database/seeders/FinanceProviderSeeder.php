<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FinanceProvider;

class FinanceProviderSeeder extends Seeder
{
    public function run(): void
    {
        $providers = [
            ['name' => 'MUF', 'jenis' => 'konvensional'],
            ['name' => 'OTO', 'jenis' => 'konvensional'],
            ['name' => 'BSI OTO', 'jenis' => 'syariah'],
        ];

        foreach ($providers as $provider) {
            FinanceProvider::updateOrCreate(
                ['name' => $provider['name']],
                ['jenis' => $provider['jenis']]
            );
        }
    }
}