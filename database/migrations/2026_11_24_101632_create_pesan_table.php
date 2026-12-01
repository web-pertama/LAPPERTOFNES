
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesan', function (Blueprint $table) {
            $table->id('id_pesan');

            $table->foreignId('id_laporan')
                ->constrained('laporan', 'id_laporan')
                ->cascadeOnDelete();

            $table->enum('pengirim', ['siswa', 'admin']);
            $table->text('isi_pesan')->nullable();

            $table->timestamp('terkirim_pada')->useCurrent();
            $table->timestamp('diterima_pada')->nullable();
            $table->timestamp('dibaca_pada')->nullable();

            $table->timestamp('dihapus_pada')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesan');
    }
};
