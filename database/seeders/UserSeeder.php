<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            // Admin Pusat
            [
                'role_id' => 3, // admin_pusat
                'division_id' => null,
                'name' => 'Admin Pusat',
                'email' => 'admin@test.com',
                'phone' => '081234567890',
                'password' => Hash::make('admin123'),
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Admin Divisi LPQ
            [
                'role_id' => 1, // admin_divisi
                'division_id' => 1, // LPQ
                'name' => 'Admin LPQ',
                'email' => 'adminlpq@test.com',
                'phone' => '081234567891',
                'password' => Hash::make('admin123'),
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Atasan Divisi LPQ
            [
                'role_id' => 2, // atasan_divisi
                'division_id' => 1, // LPQ
                'name' => 'Kepala LPQ',
                'email' => 'atasanlpq@test.com',
                'phone' => '081234567892',
                'password' => Hash::make('atasan123'),
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Admin Divisi SAQ
            [
                'role_id' => 1, // admin_divisi
                'division_id' => 2, // SAQ
                'name' => 'Admin SAQ',
                'email' => 'adminsaq@test.com',
                'phone' => '081234567893',
                'password' => Hash::make('admin123'),
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Atasan Divisi SAQ
            [
                'role_id' => 2, // atasan_divisi
                'division_id' => 2, // SAQ
                'name' => 'Kepala SAQ',
                'email' => 'atasansaq@test.com',
                'phone' => '081234567894',
                'password' => Hash::make('atasan123'),
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Admin Divisi PTD
            [
                'role_id' => 1, // admin_divisi
                'division_id' => 3, // PTD
                'name' => 'Admin PTD',
                'email' => 'adminptd@test.com',
                'phone' => '081234567895',
                'password' => Hash::make('admin123'),
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Atasan Divisi PTD
            [
                'role_id' => 2, // atasan_divisi
                'division_id' => 3, // PTD
                'name' => 'Kepala PTD',
                'email' => 'atasanptd@test.com',
                'phone' => '081234567896',
                'password' => Hash::make('atasan123'),
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('users')->insert($users);
    }
}
