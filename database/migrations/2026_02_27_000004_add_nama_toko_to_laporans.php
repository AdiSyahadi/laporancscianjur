<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('laporans', 'nama_toko')) return;
        Schema::table('laporans', function (Blueprint $table) {
            $table->string('nama_toko')->nullable()->after('no_hp');
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropColumn('nama_toko');
        });
    }
};
