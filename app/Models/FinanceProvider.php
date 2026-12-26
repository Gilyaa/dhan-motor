<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class FinanceProvider extends Model
{
    use HasFactory;

    protected $table = 'finance_providers';

    protected $fillable = [
        'name',
        'jenis',
    ];

    public function rates()
    {
        return $this->hasMany(FinanceRate::class, 'provider_id', 'id');
    }
}