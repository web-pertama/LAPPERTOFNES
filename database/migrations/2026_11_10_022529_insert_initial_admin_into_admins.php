
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('admins')->insert([
            [
                'nama_admin' => 'Admin 1',
                'username' => 'admin1',
                'password' => Hash::make('1.17092009'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_admin' => 'Admin 2',
                'username' => 'admin2',
                'password' => Hash::make('20090917'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_admin' => 'Admin 3',
                'username' => 'admin3',
                'password' => Hash::make('01082009'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'nama_admin' => 'Admin 4',
                'username' => 'admin4',
                'password' => Hash::make('31072010'),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        DB::table('admins')
            ->whereIn('username', ['admin1', 'admin2', 'admin3', 'admin4'])
            ->delete();
    }
};
