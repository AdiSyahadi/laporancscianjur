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
        if (Schema::hasTable('absensis')) return;
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->time('jam')->default(DB::raw('CURRENT_TIME'));
            $table->date('tanggal')->default(DB::raw('CURRENT_DATE'));
            $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Tugas diluar']);
            $table->enum('ubudiyah', ['Shalat Tahajud', 'Shalat Dhuha']);
            $table->string('keterangan')->nullable();
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->string('alamat')->nullable();
            $table->string('latitude')->nullable();
            $table->string('longitude')->nullable();

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
