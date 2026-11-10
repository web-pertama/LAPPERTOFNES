
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('calon_presiden')->insert([
            [
                'no_urut' => 1,
                'nama_calon' => 'Saepul',
                'foto' => null,
                'visi' => 'Mewujudkan Indonesia yang maju, adil, dan sejahtera bagi seluruh rakyat.',
                'misi' => "Meningkatkan kualitas pendidikan dan kesehatan.\nMembuka lapangan kerja untuk mengurangi pengangguran.\nMemberantas korupsi dan menegakkan hukum.\nMeningkatkan kesejahteraan masyarakat."
            ],
            [
                'no_urut' => 2,
                'nama_calon' => 'Albert',
                'foto' => null,
                'visi' => 'Mewujudkan Indonesia yang mandiri, inovatif, dan berdaya saing tinggi.',
                'misi' => "Mengembangkan teknologi dan meningkatkan kualitas pendidikan.\nMendukung UMKM dan produk lokal.\nMenciptakan pemerintahan yang jujur dan transparan.\nMemberikan kesempatan kepada generasi muda untuk berkembang."
            ]
        ]);
    }

    public function down(): void
    {
        DB::table('calon_presiden')
            ->whereIn('no_urut', [1, 2])
            ->delete();
    }
};
