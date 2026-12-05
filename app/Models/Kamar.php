<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    /** @use HasFactory<\Database\Factories\KamarFactory> */
    use HasFactory;

    protected $table = 'm_kamar';

    protected $fillable = [
        'nomor_kamar',
        'harga',
        'status_kamar',
        'is_active'
    ];

    public function assignPenghuni(): HasMany
    {
        return $this->hasMany(AssignPenghuni::class);
    }

    const AKTIF = 0;
    const NONAKTIF = 1;
    const READY = 0;
    const TERISI = 1;

    // dipakai: Kamar::tersedia()->get()
    public function scopeTersedia($query)
    {
        return $query->where('status_kamar', 0)
                     ->where('is_active', 0);
    }

    public function isAktif(): bool
    {
        return $this->is_active == self::AKTIF;
    }
}
