<?php

namespace Database\Factories;

use App\Models\Siswa;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Spp;
use Illuminate\Database\Eloquent\Factories\Factory;

class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    public function definition()
    {
        $user = User::factory()->create(['role' => 'siswa']);

        return [
            'user_id' => $user->id,
            'nisn' => $this->faker->unique()->numerify('##########'),
            'nis' => $this->faker->unique()->numerify('######'),
            'nama' => $this->faker->name(),
            'kelas_id' => Kelas::inRandomOrder()->first()?->id ?? Kelas::factory()->create()->id,
            'spp_id' => Spp::inRandomOrder()->first()?->id ?? Spp::factory()->create()->id,
            'alamat' => $this->faker->address(),
            'no_telp' => $this->faker->phoneNumber(),
        ];
    }
}
