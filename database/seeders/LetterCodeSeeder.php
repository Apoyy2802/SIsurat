<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LetterCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $letterCodes = [
            // LPQ
            [
                'division_id' => 1,
                'code' => 'LPQ/SK',
                'name' => 'Surat Keputusan LPQ',
                'description' => 'Kode untuk Surat Keputusan LPQ',
                'format' => '{code}/{number}/{month}/{year}',
                'last_number' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'division_id' => 1,
                'code' => 'LPQ/UND',
                'name' => 'Surat Undangan LPQ',
                'description' => 'Kode untuk Surat Undangan LPQ',
                'format' => '{code}/{number}/{month}/{year}',
                'last_number' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'division_id' => 1,
                'code' => 'LPQ/PEM',
                'name' => 'Surat Pemberitahuan LPQ',
                'description' => 'Kode untuk Surat Pemberitahuan LPQ',
                'format' => '{code}/{number}/{month}/{year}',
                'last_number' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // SAQ
            [
                'division_id' => 2,
                'code' => 'SAQ/SK',
                'name' => 'Surat Keputusan SAQ',
                'description' => 'Kode untuk Surat Keputusan SAQ',
                'format' => '{code}/{number}/{month}/{year}',
                'last_number' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'division_id' => 2,
                'code' => 'SAQ/UND',
                'name' => 'Surat Undangan SAQ',
                'description' => 'Kode untuk Surat Undangan SAQ',
                'format' => '{code}/{number}/{month}/{year}',
                'last_number' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'division_id' => 2,
                'code' => 'SAQ/PEM',
                'name' => 'Surat Pemberitahuan SAQ',
                'description' => 'Kode untuk Surat Pemberitahuan SAQ',
                'format' => '{code}/{number}/{month}/{year}',
                'last_number' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // PTD
            [
                'division_id' => 3,
                'code' => 'PTD/SK',
                'name' => 'Surat Keputusan PTD',
                'description' => 'Kode untuk Surat Keputusan PTD',
                'format' => '{code}/{number}/{month}/{year}',
                'last_number' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'division_id' => 3,
                'code' => 'PTD/UND',
                'name' => 'Surat Undangan PTD',
                'description' => 'Kode untuk Surat Undangan PTD',
                'format' => '{code}/{number}/{month}/{year}',
                'last_number' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'division_id' => 3,
                'code' => 'PTD/PEM',
                'name' => 'Surat Pemberitahuan PTD',
                'description' => 'Kode untuk Surat Pemberitahuan PTD',
                'format' => '{code}/{number}/{month}/{year}',
                'last_number' => 0,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('letter_codes')->insert($letterCodes);
    }
}
