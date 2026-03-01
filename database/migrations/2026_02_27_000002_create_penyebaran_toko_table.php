<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penyebaran_toko', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal_registrasi');
            $table->string('nama_cs');
            $table->string('nama_toko');
            $table->string('nama_donatur');
            $table->string('nomor_kencleng');
            $table->string('no_hp');
            $table->text('alamat');
            $table->string('status')->nullable();
            $table->text('foto_base64')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penyebaran_toko');
    }
};
