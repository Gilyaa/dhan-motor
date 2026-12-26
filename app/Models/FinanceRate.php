<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FinanceRate extends Model
{
    use HasFactory;

    protected $table = 'finance_rates';

    protected $fillable = [
        'provider_id',
        'nama_paket',
        'min_dp_persen',
        'tenor_min',
        'tenor_max',
        'rate_flat',
        'margin_syariah',
        'admin_fee',
        'asuransi',
    ];

    public function provider()
    {
        return $this->belongsTo(FinanceProvider::class, 'provider_id', 'id');
    }
}