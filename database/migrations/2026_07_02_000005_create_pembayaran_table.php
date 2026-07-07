<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignId('siswa_id')->constrained('siswa')->onDelete('cascade');
            $table->date('tgl_bayar')->nullable();
            $table->string('bulan_dibayar')->nullable();
            $table->year('tahun_dibayar')->nullable();
            $table->foreignId('spp_id')->nullable()->constrained('spp')->onDelete('set null');
            $table->bigInteger('jumlah_bayar')->default(0);
            $table->enum('jenis_pembayaran', ['spp','lainnya'])->default('spp');
            $table->enum('status', ['lunas','pending'])->default('pending');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembayaran');
    }
};
