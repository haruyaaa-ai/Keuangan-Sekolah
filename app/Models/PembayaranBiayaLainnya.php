<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranBiayaLainnya extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_biaya_lainnya';

    protected $fillable = ['pembayaran_id','biaya_lainnya_id','quantity','subtotal'];
}
