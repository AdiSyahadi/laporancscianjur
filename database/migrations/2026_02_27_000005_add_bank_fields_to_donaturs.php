<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            if (!Schema::hasColumn('laporans', 'nama_bank')) {
                $table->string('nama_bank')->nullable()->after('keterangan');
            }
            if (!Schema::hasColumn('laporans', 'no_rek')) {
                $table->string('no_rek')->nullable()->after('nama_bank');
            }
        });
    }

    public function down(): void
    {
        Schema::table('laporans', function (Blueprint $table) {
            $table->dropColumn(['nama_bank', 'no_rek']);
        });
    }
};
