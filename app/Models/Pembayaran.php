<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BiayaLainnya;
use App\Models\Siswa;
use App\Models\Spp;
use App\Models\User;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'petugas_id',
        'siswa_id',
        'tgl_bayar',
        'bulan_dibayar',
        'tahun_dibayar',
        'spp_id',
        'jumlah_bayar',
        'jenis_pembayaran',
        'status',
        'bukti',
    ];

    protected $casts = [
        'bukti' => 'array',
    ];

    protected $dates = ['tgl_bayar'];

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function spp()
    {
        return $this->belongsTo(Spp::class, 'spp_id');
    }

    public function biayaLainnya()
    {
        return $this->belongsToMany(BiayaLainnya::class, 'pembayaran_biaya_lainnya')
            ->withPivot('quantity','subtotal')
            ->withTimestamps();
    }
}
