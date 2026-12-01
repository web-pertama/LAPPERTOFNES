
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lampiran', function (Blueprint $table) {
            $table->id('id_lampiran');

            $table->foreignId('id_pesan')
                ->constrained('pesan', 'id_pesan')
                ->cascadeOnDelete();

            $table->string('nama_file', 255);
            $table->string('path_file', 255);
            $table->enum('jenis_file', ['foto', 'video']);
            $table->unsignedBigInteger('ukuran_file');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lampiran');
    }
};
