<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualans';

    protected $fillable = [
        'kode_penjualan',
        'user_id',
        'mobil_id',
        'pelanggan_id',
        'tanggal_penjualan',
        'harga_jual',
        'total_harga',
        'metode_pembayaran',
        'status',
    ];

    public function mobil()
    {
        return $this->belongsTo(Mobil::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}