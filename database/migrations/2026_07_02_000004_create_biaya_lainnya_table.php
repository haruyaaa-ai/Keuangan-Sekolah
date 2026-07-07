<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('biaya_lainnya', function (Blueprint $table) {
            $table->id();
            $table->string('nama_biaya');
            $table->bigInteger('nominal');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('biaya_lainnya');
    }
};
