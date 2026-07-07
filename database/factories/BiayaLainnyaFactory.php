<?php

namespace Database\Factories;

use App\Models\BiayaLainnya;
use Illuminate\Database\Eloquent\Factories\Factory;

class BiayaLainnyaFactory extends Factory
{
    protected $model = BiayaLainnya::class;

    public function definition()
    {
        return [
            'nama_biaya' => $this->faker->randomElement(['Uang Buku','Ekskul','Kegiatan Sekolah','Seragam']),
            'nominal' => $this->faker->numberBetween(20000,500000),
        ];
    }
}
