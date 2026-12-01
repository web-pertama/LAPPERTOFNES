
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('aspirasi');

        Schema::create('aspirasi', function (Blueprint $table) {
            $table->id('id_aspirasi');

            $table->unsignedBigInteger('id_kategori');
            $table->string('nama_pengirim', 100)->nullable();
            $table->enum('jenis_pengirim', ['siswa', 'guru', 'staf']);

            $table->string('judul', 150);
            $table->text('isi_aspirasi');

            $table->char('kode_tracking_hash', 64)->unique();

            $table->enum('status', [
                'menunggu',
                'diproses',
                'selesai',
                'ditolak'
            ])->default('menunggu');

            $table->timestamp('tanggal_kirim')->useCurrent();
            $table->timestamps();

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aspirasi');
    }
};
