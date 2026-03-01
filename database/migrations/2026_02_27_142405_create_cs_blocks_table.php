<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('cs_blocks', function (Blueprint $table) {
            $table->id();
            $table->string('nama_cs');
            $table->date('tanggal_blokir');
            $table->string('jam_blokir');
            $table->string('alasan_blokir');
            $table->string('status')->default('Diblokir');
            $table->text('catatan')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cs_blocks');
    }
};
