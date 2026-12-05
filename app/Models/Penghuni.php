<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Penghuni extends Model
{
    /** @use HasFactory<\Database\Factories\PenghuniFactory> */
    use HasFactory;

    protected $table = 'm_penghuni';

    protected $fillable = [
        'nama_lengkap',
        'no_hp',
        'email'
    ];

    public function assignPenghuni(): HasOne
    {
        return $this->hasOne(AssignPenghuni::class);
    }
}
