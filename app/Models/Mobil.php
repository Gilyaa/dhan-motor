<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mobil extends Model
{
    use HasFactory;

    protected $table = 'mobils';

    protected $fillable = [
        'merek',
        'tipe',
        'tahun',
        'warna',
        'nomor_polisi',
        'harga_beli',
        'harga_jual',
        'status',
        'kondisi',
        'deskripsi',
    ];

    public function gambars()
    {
        return $this->hasMany(MobilGambar::class, 'mobil_id', 'id');
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'mobil_id', 'id');
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'mobil_id', 'id');
    }
}