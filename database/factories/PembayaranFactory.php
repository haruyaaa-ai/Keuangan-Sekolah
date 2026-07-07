<?php

namespace Database\Factories;

use App\Models\Pembayaran;
use App\Models\Siswa;
use App\Models\User;
use App\Models\Spp;
use Illuminate\Database\Eloquent\Factories\Factory;

class PembayaranFactory extends Factory
{
    protected $model = Pembayaran::class;

    public function definition()
    {
        $siswa = Siswa::inRandomOrder()->first() ?? Siswa::factory()->create();
        $petugas = User::where('role','petugas')->inRandomOrder()->first() ?? User::factory()->create(['role'=>'petugas']);
        $spp = Spp::inRandomOrder()->first() ?? Spp::factory()->create();

        return [
            'petugas_id' => $petugas->id,
            'siswa_id' => $siswa->id,
            'tgl_bayar' => $this->faker->dateTimeBetween('-1 year','now'),
            'bulan_dibayar' => $this->faker->monthName(),
            'tahun_dibayar' => $this->faker->year(),
            'spp_id' => $spp->id,
            'jumlah_bayar' => $spp->nominal,
            'jenis_pembayaran' => 'spp',
            'status' => $this->faker->randomElement(['lunas','pending']),
        ];
    }
}
