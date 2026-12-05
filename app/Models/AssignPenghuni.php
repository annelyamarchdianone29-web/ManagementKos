<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AssignPenghuni extends Model
{
    /** @use HasFactory<\Database\Factories\AssignPenghuniFactory> */
    use HasFactory;

    protected $table = 't_assign_penghuni';

    protected $fillable = [
        'penghuni_id',
        'kamar_id'
    ];

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(Pembayaran::class, 't_assign_penghuni_id');
    }
}
