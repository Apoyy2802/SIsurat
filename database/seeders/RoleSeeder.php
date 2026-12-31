<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'admin_divisi',
                'display_name' => 'Admin Divisi',
                'description' => 'Admin yang mengelola surat dan notulen di divisi',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'atasan_divisi',
                'display_name' => 'Atasan Divisi',
                'description' => 'Atasan yang menyetujui surat dan memberikan tindak lanjut rapat',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'admin_pusat',
                'display_name' => 'Admin Pusat',
                'description' => 'Admin pusat yang mengelola seluruh sistem dan generate QR Code',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('roles')->insert($roles);
    }
}
