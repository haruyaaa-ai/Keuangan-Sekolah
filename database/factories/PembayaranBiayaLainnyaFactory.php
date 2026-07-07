<?php

namespace Database\Factories;

use App\Models\PembayaranBiayaLainnya;
use App\Models\Pembayaran;
use App\Models\BiayaLainnya;
use Illuminate\Database\Eloquent\Factories\Factory;

class PembayaranBiayaLainnyaFactory extends Factory
{
    protected $model = PembayaranBiayaLainnya::class;

    public function definition()
    {
        $p = Pembayaran::inRandomOrder()->first() ?? Pembayaran::factory()->create();
        $b = BiayaLainnya::inRandomOrder()->first() ?? BiayaLainnya::factory()->create();
        $qty = $this->faker->numberBetween(1,3);

        return [
            'pembayaran_id' => $p->id,
            'biaya_lainnya_id' => $b->id,
            'quantity' => $qty,
            'subtotal' => $b->nominal * $qty,
        ];
    }
}
