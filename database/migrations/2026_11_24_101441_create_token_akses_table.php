
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
public function up(): void
{
    Schema::create('token_akses', function (Blueprint $table) {
        $table->string('token_hash')->primary();
        $table->integer('maksimal_aktivasi')->default(37);
        $table->integer('jumlah_aktivasi')->default(0);
    });
}


    public function down(): void
    {
        Schema::dropIfExists('token_akses');
    }
};
