<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DivisionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $divisions = [
            [
                'code' => 'LPQ',
                'name' => 'Lembaga Pendidikan Al-Quran',
                'description' => 'Divisi yang mengelola pendidikan Al-Quran',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'SAQ',
                'name' => 'Sekolah Alam Quran',
                'description' => 'Divisi yang mengelola Sekolah Alam Quran',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'code' => 'PTD',
                'name' => 'PTD Ar Rahman',
                'description' => 'Divisi PTD Ar Rahman',
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('divisions')->insert($divisions);
    }
}
