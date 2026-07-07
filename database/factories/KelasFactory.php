<?php

namespace Database\Factories;

use App\Models\Kelas;
use Illuminate\Database\Eloquent\Factories\Factory;

class KelasFactory extends Factory
{
    protected $model = Kelas::class;

    public function definition()
    {
        return [
            'nama_kelas' => $this->faker->randomElement(['X IPA','X IPS','XI IPA','XI IPS','XII IPA','XII IPS']),
            'kompetensi_keahlian' => $this->faker->randomElement(['Teknik','Bisnis','Multimedia','Akuntansi']),
        ];
    }
}
