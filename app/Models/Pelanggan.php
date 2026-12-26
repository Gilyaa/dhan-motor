<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggans';

    protected $fillable = [
        'nama',
        'no_hp',
        'alamat',
    ];

    public function leads()
    {
        return $this->hasMany(Lead::class);
    }

    public function penjualans()
    {
        return $this->hasMany(Penjualan::class, 'pelanggan_id', 'id');
    }
}