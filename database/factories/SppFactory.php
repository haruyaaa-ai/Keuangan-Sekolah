<?php

namespace Database\Factories;

use App\Models\Spp;
use Illuminate\Database\Eloquent\Factories\Factory;

class SppFactory extends Factory
{
    protected $model = Spp::class;

    public function definition()
    {
        return [
            'tahun' => $this->faker->year(),
            'nominal' => $this->faker->numberBetween(500000,3000000),
        ];
    }
}
