<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin and petugas
        \App\Models\User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@sekolah.local',
            'role' => 'admin',
            'password' => bcrypt('password'),
        ]);

        \App\Models\User::factory()->create([
            'name' => 'Petugas',
            'email' => 'petugas@sekolah.local',
            'role' => 'petugas',
            'password' => bcrypt('password'),
        ]);

        // Create kelas
        \App\Models\Kelas::factory()->count(5)->create();

        // Create spp
        \App\Models\Spp::factory()->count(3)->create();

        // Create biaya lainnya
        \App\Models\BiayaLainnya::factory()->count(6)->create();

        // Create students
        \App\Models\Siswa::factory()->count(30)->create();

        // Create pembayaran: mostly SPP, some biaya lainnya
        \App\Models\Pembayaran::factory()->count(70)->create();

        \App\Models\Pembayaran::factory()->count(20)->state([
            'jenis_pembayaran' => 'lainnya',
            'spp_id' => null,
            'jumlah_bayar' => 0,
        ])->create()->each(function ($payment) {
            $biayaItems = \App\Models\BiayaLainnya::inRandomOrder()->take(rand(1, 3))->get();
            $total = 0;
            foreach ($biayaItems as $item) {
                $qty = rand(1, 3);
                $subtotal = $item->nominal * $qty;
                $payment->biayaLainnya()->attach($item->id, ['quantity' => $qty, 'subtotal' => $subtotal]);
                $total += $subtotal;
            }
            $payment->update(['jumlah_bayar' => $total]);
        });

        // Activity logs
        \App\Models\ActivityLog::factory()->count(50)->create();
    }
}
