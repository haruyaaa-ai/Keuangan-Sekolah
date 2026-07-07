<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('pembayaran_biaya_lainnya', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pembayaran_id')->constrained('pembayaran')->onDelete('cascade');
            $table->foreignId('biaya_lainnya_id')->constrained('biaya_lainnya')->onDelete('cascade');
            $table->integer('quantity')->default(1);
            $table->bigInteger('subtotal')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pembayaran_biaya_lainnya');
    }
};
