<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pembayaran extends Model
{
    /** @use HasFactory<\Database\Factories\PembayaranFactory> */
    use HasFactory;

    protected $table = 't_pembayaran';

    protected $fillable = [
        'kode_transaksi',
        't_assign_penghuni_id',
        'nominal_pembayaran',
        'status'
    ];

    public function assignPenghuni(): BelongsTo
    {
        return $this->belongsTo(AssignPenghuni::class, 't_assign_penghuni_id');
    }

    protected static function booted()
    {
        // pengganti trigger kode_transaksi di MySQL
        static::creating(function ($p) {
            $p->kode_transaksi ??= 'TRX-' . now()->format('Ymd') . '-' . strtoupper(str()->random(5));
        });
    }
}
