<?php

namespace Database\Seeders;

use App\Models\MeetingNote;
use App\Models\User;
use Illuminate\Database\Seeder;

class MeetingNoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get admin divisi users
        $adminLPQ = User::where('email', 'adminlpq@test.com')->first();
        $adminSAQ = User::where('email', 'adminsaq@test.com')->first();
        $adminPTD = User::where('email', 'adminptd@test.com')->first();

        // Meeting Notes for LPQ Division
        if ($adminLPQ) {
            MeetingNote::create([
                'meeting_number' => 'NOT/LPQ/001/09/2026',
                'division_id' => 1, // LPQ
                'created_by' => $adminLPQ->id,
                'title' => 'Rapat Bulanan Mei',
                'meeting_date' => '2026-05-12',
                'start_time' => '09:00:00',
                'end_time' => '11:00:00',
                'location' => 'Ruang Rapat LPQ',
                'attendees' => json_encode(['Ahmad', 'Budi', 'Citra', 'Dedi']),
                'agenda' => 'Evaluasi program bulan lalu dan perencanaan program bulan depan',
                'discussion' => 'Membahas pencapaian dan kendala program bulan lalu. Tim berhasil mencapai target 85% dari yang direncanakan. Beberapa kendala yang dihadapi antara lain kurangnya koordinasi antar tim dan keterbatasan sumber daya.',
                'decisions' => 'Perlu meningkatkan koordinasi tim melalui rapat rutin mingguan. Alokasi tambahan sumber daya akan diajukan ke manajemen.'
            ]);

            MeetingNote::create([
                'meeting_number' => 'NOT/LPQ/002/09/2026',
                'division_id' => 1,
                'created_by' => $adminLPQ->id,
                'title' => 'Evaluasi Program Semester',
                'meeting_date' => '2026-05-10',
                'start_time' => '14:00:00',
                'end_time' => '16:00:00',
                'location' => 'Aula LPQ',
                'attendees' => json_encode(['Eka', 'Fani', 'Gani', 'Hani']),
                'agenda' => 'Review program semester dan penyusunan laporan',
                'discussion' => 'Diskusi hasil evaluasi program semester ini. Program berjalan dengan baik dengan tingkat partisipasi mencapai 90%. Perlu ada perbaikan di sistem pelaporan.',
                'decisions' => 'Lanjutkan program yang efektif dan tingkatkan sistem pelaporan dengan digitalisasi.'
            ]);

            MeetingNote::create([
                'meeting_number' => 'NOT/LPQ/003/09/2026',
                'division_id' => 1,
                'created_by' => $adminLPQ->id,
                'title' => 'Rapat Koordinasi Antar Tim',
                'meeting_date' => '2026-05-09',
                'start_time' => '10:00:00',
                'end_time' => '12:00:00',
                'location' => 'Ruang Meeting LPQ',
                'attendees' => json_encode(['Ika', 'Joko', 'Kiki', 'Lala']),
                'agenda' => 'Koordinasi antar tim dan pembagian tugas',
                'discussion' => 'Membahas pembagian tugas dan tanggung jawab masing-masing tim. Perlu ada koordinator khusus untuk memfasilitasi komunikasi antar tim.',
                'decisions' => 'Dibentuk tim koordinasi khusus dengan ketua koordinator dipilih dari senior staff.'
            ]);
        }

        // Meeting Notes for SAQ Division
        if ($adminSAQ) {
            MeetingNote::create([
                'meeting_number' => 'NOT/SAQ/001/09/2026',
                'division_id' => 2, // SAQ
                'created_by' => $adminSAQ->id,
                'title' => 'Rapat Evaluasi Kualitas',
                'meeting_date' => '2026-05-11',
                'start_time' => '13:00:00',
                'end_time' => '15:00:00',
                'location' => 'Ruang Rapat SAQ',
                'attendees' => json_encode(['Maman', 'Nina', 'Oki']),
                'agenda' => 'Evaluasi standar kualitas pelayanan',
                'discussion' => 'Membahas hasil audit kualitas bulan lalu. Beberapa area memerlukan perbaikan untuk meningkatkan standar pelayanan.',
                'decisions' => 'Implementasi sistem Quality Management baru dan pelatihan untuk staff.'
            ]);
        }

        // Meeting Notes for PTD Division
        if ($adminPTD) {
            MeetingNote::create([
                'meeting_number' => 'NOT/PTD/001/09/2026',
                'division_id' => 3, // PTD
                'created_by' => $adminPTD->id,
                'title' => 'Rapat Perencanaan Dakwah',
                'meeting_date' => '2026-05-08',
                'start_time' => '08:00:00',
                'end_time' => '10:00:00',
                'location' => 'Ruang Rapat PTD',
                'attendees' => json_encode(['Pandu', 'Qori', 'Rini']),
                'agenda' => 'Perencanaan program dakwah bulan depan',
                'discussion' => 'Menyusun jadwal dan materi dakwah untuk bulan depan. Perlu ada diversifikasi metode dakwah untuk menjangkau lebih banyak jamaah.',
                'decisions' => 'Akan ada program dakwah online dan offline dengan tema yang disesuaikan dengan kebutuhan jamaah.'
            ]);
        }

        $this->command->info('Meeting notes seeded successfully!');
    }
}
