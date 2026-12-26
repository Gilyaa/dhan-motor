<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MobilGambar extends Model
{
    use HasFactory;

    protected $table = 'mobil_gambars';

    protected $fillable = [
        'mobil_id',
        'path',
    ];

    public function mobil()
    {
        return $this->belongsTo(Mobil::class, 'mobil_id', 'id');
    }
}