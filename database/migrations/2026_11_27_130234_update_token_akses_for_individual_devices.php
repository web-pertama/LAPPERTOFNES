
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('token_akses', function (Blueprint $table) {

            $table->unsignedBigInteger('id_pengguna')
                ->nullable()
                ->after('token_hash');

            $table->foreign('id_pengguna')
                ->references('id_pengguna')
                ->on('pengguna')
                ->nullOnDelete();

            $table->timestamp('digunakan_pada')
                ->nullable();

            $table->timestamp('dicabut_pada')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('token_akses', function (Blueprint $table) {

            $table->dropForeign(['id_pengguna']);

            $table->dropColumn([
                'id_pengguna',
                'digunakan_pada',
                'dicabut_pada',
            ]);
        });
    }
};
