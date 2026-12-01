<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->string('kode_pemulihan_hash', 64)
                ->nullable()
                ->unique()
                ->after('kode_perangkat');
        });
    }

    public function down(): void
    {
        Schema::table('pengguna', function (Blueprint $table) {
            $table->dropUnique(['kode_pemulihan_hash']);
            $table->dropColumn('kode_pemulihan_hash');
        });
    }
};
