
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('tanggapan');

        Schema::create('tanggapan', function (Blueprint $table) {
            $table->id('id_tanggapan');

            $table->unsignedBigInteger('id_aspirasi');
            $table->string('username', 50);
            $table->text('isi_tanggapan');

            $table->timestamp('tanggal_tanggapan')->useCurrent();

            $table->timestamps();

            $table->foreign('id_aspirasi')
                ->references('id_aspirasi')
                ->on('aspirasi')
                ->onDelete('cascade');

            $table->foreign('username')
                ->references('username')
                ->on('admin')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tanggapan');
    }
};
