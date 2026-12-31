<?php

namespace Database\Seeders;

use App\Models\Division;
use App\Models\Letter;
use App\Models\LetterCode;
use App\Models\User;
use Illuminate\Database\Seeder;

class LetterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get divisions and users
        $lpqDivision = Division::where('code', 'LPQ')->first();
        $saqDivision = Division::where('code', 'SAQ')->first();
        $ptdDivision = Division::where('code', 'PTD')->first();
        
        $adminLPQ = User::where('email', 'adminlpq@test.com')->first();
        $adminSAQ = User::where('email', 'adminsaq@test.com')->first();
        $adminPTD = User::where('email', 'adminptd@test.com')->first();

        // Get letter codes
        $lpqSK = LetterCode::where('code', 'LPQ/SK')->first();
        $lpqUND = LetterCode::where('code', 'LPQ/UND')->first();
        $lpqPEM = LetterCode::where('code', 'LPQ/PEM')->first();
        $saqSK = LetterCode::where('code', 'SAQ/SK')->first();
        $saqUND = LetterCode::where('code', 'SAQ/UND')->first();
        $ptdSK = LetterCode::where('code', 'PTD/SK')->first();

        // Create incoming letters for LPQ Division
        $incomingLettersLPQ = [
            [
                'letter_number' => 'LPQ/SK/001/09/2026',
                'letter_code_id' => $lpqSK->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'incoming',
                'subject' => 'Permohonan Upgrade Server Database',
                'content' => 'Dengan hormat, kami mengajukan permohonan untuk melakukan upgrade server database guna meningkatkan performa dan kapasitas penyimpanan data.',
                'sender' => 'Kepala Divisi SAQ',
                'recipient' => 'Kepala Divisi LPQ',
                'letter_date' => '2026-09-01',
                'status' => 'approved',
            ],
            [
                'letter_number' => 'LPQ/UND/002/09/2026',
                'letter_code_id' => $lpqUND->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'incoming',
                'subject' => 'Undangan Rapat Koordinasi Bulanan',
                'content' => 'Dengan hormat, kami mengundang Bapak/Ibu untuk menghadiri rapat koordinasi bulanan pada tanggal 15 September 2026.',
                'sender' => 'Kepala Divisi PTD',
                'recipient' => 'Kepala Divisi LPQ',
                'letter_date' => '2026-09-03',
                'status' => 'pending',
            ],
            [
                'letter_number' => 'LPQ/PEM/003/09/2026',
                'letter_code_id' => $lpqPEM->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'incoming',
                'subject' => 'Pemberitahuan Pemeliharaan Sistem',
                'content' => 'Bersama ini kami beritahkan bahwa akan dilakukan pemeliharaan sistem pada tanggal 20 September 2026.',
                'sender' => 'Tim IT Infrastructure',
                'recipient' => 'Seluruh Divisi',
                'letter_date' => '2026-09-05',
                'status' => 'approved',
            ],
            [
                'letter_number' => 'LPQ/SK/004/09/2026',
                'letter_code_id' => $lpqSK->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'incoming',
                'subject' => 'Pengajuan Budget Operasional Q4',
                'content' => 'Dengan ini kami ajukan anggaran operasional untuk kuartal 4 tahun 2026.',
                'sender' => 'Finance Manager',
                'recipient' => 'Kepala Divisi LPQ',
                'letter_date' => '2026-09-08',
                'status' => 'pending',
            ],
            [
                'letter_number' => 'LPQ/UND/005/09/2026',
                'letter_code_id' => $lpqUND->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'incoming',
                'subject' => 'Undangan Workshop Peningkatan Kualitas',
                'content' => 'Kami mengundang untuk mengikuti workshop peningkatan kualitas pada tanggal 25 September 2026.',
                'sender' => 'Learning & Development',
                'recipient' => 'Divisi LPQ',
                'letter_date' => '2026-09-10',
                'status' => 'rejected',
                'notes' => 'Jadwal bentrok dengan kegiatan lain',
            ],
        ];

        foreach ($incomingLettersLPQ as $letterData) {
            Letter::create($letterData);
        }

        // Create incoming letters for SAQ Division
        $incomingLettersSAQ = [
            [
                'letter_number' => 'SAQ/SK/006/09/2026',
                'letter_code_id' => $saqSK->id,
                'division_id' => $saqDivision->id,
                'created_by' => $adminSAQ->id,
                'type' => 'incoming',
                'subject' => 'Keputusan Perubahan SOP',
                'content' => 'Berdasarkan evaluasi, kami putuskan untuk melakukan perubahan SOP yang berlaku mulai 1 Oktober 2026.',
                'sender' => 'Direktur Operasional',
                'recipient' => 'Kepala Divisi SAQ',
                'letter_date' => '2026-09-02',
                'status' => 'approved',
            ],
            [
                'letter_number' => 'SAQ/UND/007/09/2026',
                'letter_code_id' => $saqUND->id,
                'division_id' => $saqDivision->id,
                'created_by' => $adminSAQ->id,
                'type' => 'incoming',
                'subject' => 'Undangan Sosialisasi Kebijakan Baru',
                'content' => 'Dengan hormat, kami mengundang untuk mengikuti sosialisasi kebijakan baru pada tanggal 18 September 2026.',
                'sender' => 'HR Department',
                'recipient' => 'Divisi SAQ',
                'letter_date' => '2026-09-06',
                'status' => 'pending',
            ],
        ];

        foreach ($incomingLettersSAQ as $letterData) {
            Letter::create($letterData);
        }

        // Create incoming letters for PTD Division
        $incomingLettersPTD = [
            [
                'letter_number' => 'PTD/SK/008/09/2026',
                'letter_code_id' => $ptdSK->id,
                'division_id' => $ptdDivision->id,
                'created_by' => $adminPTD->id,
                'type' => 'incoming',
                'subject' => 'Keputusan Alokasi Anggaran',
                'content' => 'Bersama ini kami sampaikan keputusan alokasi anggaran untuk program tahun 2027.',
                'sender' => 'Finance Director',
                'recipient' => 'Kepala Divisi PTD',
                'letter_date' => '2026-09-04',
                'status' => 'pending',
            ],
        ];

        foreach ($incomingLettersPTD as $letterData) {
            Letter::create($letterData);
        }

        // Create outgoing letters for LPQ Division
        $outgoingLettersLPQ = [
            [
                'letter_number' => 'LPQ/SK/009/09/2026',
                'letter_code_id' => $lpqSK->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'outgoing',
                'subject' => 'Pengajuan Pembelian Peralatan IT',
                'content' => 'Dengan hormat, kami mengajukan permohonan pembelian peralatan IT untuk mendukung operasional divisi.',
                'sender' => 'Divisi LPQ',
                'recipient' => 'Divisi Keuangan',
                'letter_date' => '2026-09-11',
                'status' => 'draft',
            ],
            [
                'letter_number' => 'LPQ/UND/010/09/2026',
                'letter_code_id' => $lpqUND->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'outgoing',
                'subject' => 'Undangan Rapat Internal Divisi',
                'content' => 'Bersama ini kami mengundang seluruh staff untuk menghadiri rapat internal pada tanggal 18 September 2026.',
                'sender' => 'Kepala Divisi LPQ',
                'recipient' => 'Seluruh Staff LPQ',
                'letter_date' => '2026-09-11',
                'status' => 'pending',
            ],
            [
                'letter_number' => 'LPQ/PEM/011/09/2026',
                'letter_code_id' => $lpqPEM->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'outgoing',
                'subject' => 'Pemberitahuan Perubahan Jadwal',
                'content' => 'Dengan ini kami beritahkan bahwa terdapat perubahan jadwal kegiatan menjadi tanggal 22 September 2026.',
                'sender' => 'Divisi LPQ',
                'recipient' => 'Seluruh Divisi',
                'letter_date' => '2026-09-11',
                'status' => 'approved',
            ],
        ];

        foreach ($outgoingLettersLPQ as $letterData) {
            Letter::create($letterData);
        }

        // Create outgoing letters for SAQ Division
        $outgoingLettersSAQ = [
            [
                'letter_number' => 'SAQ/SK/012/09/2026',
                'letter_code_id' => $saqSK->id,
                'division_id' => $saqDivision->id,
                'created_by' => $adminSAQ->id,
                'type' => 'outgoing',
                'subject' => 'Keputusan Pelaksanaan Audit Internal',
                'content' => 'Berdasarkan rapat koordinasi, kami putuskan untuk melakukan audit internal pada minggu ketiga September 2026.',
                'sender' => 'Divisi SAQ',
                'recipient' => 'Seluruh Divisi',
                'letter_date' => '2026-09-11',
                'status' => 'approved',
            ],
            [
                'letter_number' => 'SAQ/UND/013/09/2026',
                'letter_code_id' => $saqUND->id,
                'division_id' => $saqDivision->id,
                'created_by' => $adminSAQ->id,
                'type' => 'outgoing',
                'subject' => 'Draft Undangan Training Karyawan',
                'content' => 'Kami merencanakan training untuk karyawan pada bulan Oktober 2026.',
                'sender' => 'Divisi SAQ',
                'recipient' => 'HR Department',
                'letter_date' => '2026-09-11',
                'status' => 'draft',
            ],
        ];

        foreach ($outgoingLettersSAQ as $letterData) {
            Letter::create($letterData);
        }

        // Create outgoing letters for PTD Division
        $outgoingLettersPTD = [
            [
                'letter_number' => 'PTD/SK/014/09/2026',
                'letter_code_id' => $ptdSK->id,
                'division_id' => $ptdDivision->id,
                'created_by' => $adminPTD->id,
                'type' => 'outgoing',
                'subject' => 'Draft Keputusan Alokasi Budget',
                'content' => 'Draft keputusan untuk alokasi budget tahun 2027.',
                'sender' => 'Divisi PTD',
                'recipient' => 'Direktur Keuangan',
                'letter_date' => '2026-09-11',
                'status' => 'draft',
            ],
        ];

        foreach ($outgoingLettersPTD as $letterData) {
            Letter::create($letterData);
        }

        // Create archived letters for LPQ Division (for testing archives page)
        $archivedLettersLPQ = [
            [
                'letter_number' => 'LPQ/SK/015/08/2026',
                'letter_code_id' => $lpqSK->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'incoming',
                'subject' => 'Laporan Kinerja Bulan Juli 2026',
                'content' => 'Terlampir laporan kinerja divisi untuk periode Juli 2026.',
                'sender' => 'Tim Performance',
                'recipient' => 'Kepala Divisi LPQ',
                'letter_date' => '2026-08-15',
                'status' => 'archived',
            ],
            [
                'letter_number' => 'LPQ/UND/016/08/2026',
                'letter_code_id' => $lpqUND->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'outgoing',
                'subject' => 'Undangan Rapat Evaluasi Semester 1',
                'content' => 'Kami mengundang untuk menghadiri rapat evaluasi semester 1 tahun 2026.',
                'sender' => 'Divisi LPQ',
                'recipient' => 'Seluruh Staff',
                'letter_date' => '2026-08-20',
                'status' => 'archived',
            ],
            [
                'letter_number' => 'LPQ/PEM/017/07/2026',
                'letter_code_id' => $lpqPEM->id,
                'division_id' => $lpqDivision->id,
                'created_by' => $adminLPQ->id,
                'type' => 'incoming',
                'subject' => 'Pemberitahuan Libur Nasional',
                'content' => 'Bersama ini kami beritahkan jadwal libur nasional untuk bulan Agustus 2026.',
                'sender' => 'HR Department',
                'recipient' => 'Seluruh Karyawan',
                'letter_date' => '2026-07-25',
                'status' => 'archived',
            ],
        ];

        foreach ($archivedLettersLPQ as $letterData) {
            Letter::create($letterData);
        }

        // Update last_number in letter_codes
        $allLetterCodes = LetterCode::all();
        foreach ($allLetterCodes as $code) {
            $lastNumber = Letter::where('letter_code_id', $code->id)->count();
            $code->update(['last_number' => $lastNumber]);
        }
    }
}
