<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BiayaLainnya extends Model
{
    use HasFactory;

    protected $table = 'biaya_lainnya';

    protected $fillable = ['nama_biaya','nominal'];

    public function pembayarans()
    {
        return $this->belongsToMany(Pembayaran::class, 'pembayaran_biaya_lainnya')
            ->withPivot('quantity','subtotal')
            ->withTimestamps();
    }
}
