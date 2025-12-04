<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Admin (ID 1)
        DB::table('roles')->insert([
            'id' => 1,
            'name' => 'admin',
            'description' => 'Administrator sistem, memiliki akses penuh.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // 2. Mahasiswa (ID 2) - Pelapor
        DB::table('roles')->insert([
            'id' => 2,
            'name' => 'mahasiswa',
            'description' => 'Pengguna biasa yang dapat membuat laporan pengaduan.',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}