<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'mobil_id',
        'nama',
        'no_hp',
        'alamat',
        'catatan',
        'status',
        'pelanggan_id',
        'tanggal_konversi',
    ];

    protected $casts = [
        'tanggal_konversi' => 'datetime',
    ];

    public function mobil()
    {
        return $this->belongsTo(Mobil::class);
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class);
    }
}