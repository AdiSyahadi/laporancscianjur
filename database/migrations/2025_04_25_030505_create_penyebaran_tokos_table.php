<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('penyebaran_tokos', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('nama_cs');
            $table->string('nama_toko');
            $table->string('nama_pemilik');
            $table->string('nomor_kencleng');
            $table->string('no_hp');
            $table->text('alamat');
            $table->decimal('latitude', 10, 6)->nullable();
            $table->decimal('longitude', 10, 6)->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penyebaran_tokos');
    }
};
