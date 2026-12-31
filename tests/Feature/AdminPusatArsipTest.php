<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Letter;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\LetterCodeSeeder;
use Database\Seeders\LetterSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPusatArsipTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminPusat;

    protected Division $lpq;

    protected Role $roleAdminDivisi;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
        $this->seed(DivisionSeeder::class);
        $this->seed(UserSeeder::class);
        $this->seed(LetterCodeSeeder::class);
        $this->seed(LetterSeeder::class);

        $this->roleAdminDivisi = Role::where('name', 'admin_divisi')->firstOrFail();
        $this->lpq = Division::where('code', 'LPQ')->firstOrFail();
        $this->adminPusat = User::where('email', 'admin@test.com')->firstOrFail();
    }

    public function test_admin_pusat_dapat_membuka_halaman_arsip(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.arsip'));

        $response->assertOk();
        $response->assertSee('Arsip Surat');
        $response->assertSee('admin-pusat-arsip.css');
        $response->assertSee('3 surat diarsipkan');
        $response->assertSee('ar-archives-table');
        $response->assertSee('Cari Surat');
        $response->assertSee('Terapkan Filter');
        // Kolom divisi (karena Admin Pusat melihat lintas divisi)
        $response->assertSee($this->lpq->name);
        // Link detail menautkan ke halaman detail pengajuan
        $response->assertSee('/admin-pusat/pengajuan/', false);
    }

    public function test_halaman_arsip_menampilkan_sidebar_dengan_menu_arsip_aktif(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.arsip'));

        $response->assertOk();

        foreach ([
            'Dashboard',
            'Pengajuan Surat',
            'User Management',
            'Divisi',
            'Kode Surat',
            'Semua Surat',
            'Semua Notulensi',
            'Arsip',
            'Pengaturan',
        ] as $menu) {
            $response->assertSee($menu);
        }

        // Menu "Arsip" harus aktif pada halaman ini
        $response->assertSeeInOrder(['nav-link active', 'Arsip'], false);
    }

    public function test_hanya_surat_berstatus_archived_yang_tampil(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.arsip'));

        $response->assertOk();
        $response->assertSee('3 surat diarsipkan');
        $response->assertSee('Laporan Kinerja Bulan Juli 2026');
        $response->assertSee('Undangan Rapat Evaluasi Semester 1');
        $response->assertSee('Pemberitahuan Libur Nasional');
        // Surat berstatus lain tidak boleh muncul
        $response->assertDontSee('Permohonan Upgrade Server Database');
    }

    public function test_pencarian_berdasarkan_nomor_surat_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.arsip', ['search' => 'LPQ/SK/015']));

        $response->assertOk();
        $response->assertSee('1 surat diarsipkan');
        $response->assertSee('Laporan Kinerja Bulan Juli 2026');
        $response->assertDontSee('Undangan Rapat Evaluasi Semester 1');
    }

    public function test_pencarian_berdasarkan_perihal_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.arsip', ['search' => 'Libur Nasional']));

        $response->assertOk();
        $response->assertSee('1 surat diarsipkan');
        $response->assertSee('Pemberitahuan Libur Nasional');
        $response->assertDontSee('Laporan Kinerja Bulan Juli 2026');
    }

    public function test_filter_jenis_surat_masuk_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.arsip', ['type' => 'incoming']));

        $response->assertOk();
        $response->assertSee('2 surat diarsipkan');
        $response->assertSee('Laporan Kinerja Bulan Juli 2026');
        $response->assertSee('Pemberitahuan Libur Nasional');
        $response->assertDontSee('Undangan Rapat Evaluasi Semester 1'); // surat keluar
    }

    public function test_filter_jenis_surat_keluar_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.arsip', ['type' => 'outgoing']));

        $response->assertOk();
        $response->assertSee('1 surat diarsipkan');
        $response->assertSee('Undangan Rapat Evaluasi Semester 1');
        $response->assertDontSee('Laporan Kinerja Bulan Juli 2026'); // surat masuk
    }

    public function test_filter_rentang_tanggal_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.arsip', [
            'date_from' => '2026-08-01',
            'date_to' => '2026-08-31',
        ]));

        $response->assertOk();
        $response->assertSee('2 surat diarsipkan');
        $response->assertSee('Laporan Kinerja Bulan Juli 2026'); // 15 Agustus
        $response->assertSee('Undangan Rapat Evaluasi Semester 1'); // 20 Agustus
        $response->assertDontSee('Pemberitahuan Libur Nasional'); // 25 Juli
    }

    public function test_filter_kombinasi_pencarian_dan_jenis_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.arsip', [
            'search' => 'Undangan',
            'type' => 'incoming',
        ]));

        $response->assertOk();
        $response->assertSee('0 surat diarsipkan');
        $response->assertSee('Tidak ada arsip');
        // Undangan Rapat adalah surat keluar, jadi kombinasi ini tidak ada hasilnya
        $response->assertDontSee('Undangan Rapat Evaluasi Semester 1');
    }

    public function test_empty_state_muncul_ketika_tidak_ada_hasil(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.arsip', ['search' => 'tidak-ada-surat-ini']));

        $response->assertOk();
        $response->assertSee('Tidak ada arsip');
        $response->assertSee('Belum ada surat yang diarsipkan dengan filter yang dipilih.');
        $response->assertSee('0 surat diarsipkan');
    }

    public function test_filter_nilai_tidak_valid_diabaikan(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.arsip', ['type' => 'bukan-tipe']));

        $response->assertOk();
        // Filter tidak valid tidak di-apply, seluruh 3 surat arsip tetap tampil
        $response->assertSee('3 surat diarsipkan');
    }

    public function test_paginasi_halaman_kedua_bekerja(): void
    {
        // Tambah 9 surat arsip agar total 12 dan muat lebih dari satu halaman
        $base = Letter::where('letter_number', 'LPQ/SK/015/08/2026')->firstOrFail();
        for ($i = 1; $i <= 9; $i++) {
            $clone = $base->replicate(['letter_number', 'subject', 'letter_date']);
            $clone->letter_number = sprintf('LPQ/SK/9%02d/01/2026', $i);
            $clone->subject = "Arsip Tambahan {$i}";
            $clone->letter_date = sprintf('2026-01-%02d', $i);
            $clone->save();
        }

        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.arsip', ['page' => 2]));

        $response->assertOk();
        $response->assertSee('12 surat diarsipkan');
        $response->assertSee('Arsip Tambahan 1');
        $response->assertSee('Arsip Tambahan 2');
        // Surat terbaru (halaman pertama) tidak boleh tampil di halaman kedua
        $response->assertDontSee('Undangan Rapat Evaluasi Semester 1');
    }

    public function test_user_selain_admin_pusat_tidak_dapat_mengakses(): void
    {
        $user = User::create([
            'name' => 'Admin Divisi Biasa',
            'email' => 'admin.divisi.lpq@test.com',
            'password' => bcrypt('password123'),
            'role_id' => $this->roleAdminDivisi->id,
            'division_id' => $this->lpq->id,
            'is_active' => true,
        ]);

        $response = $this->actingAs($user)->get(route('admin-pusat.arsip'));

        $response->assertForbidden();
    }

    public function test_tombol_lihat_membuka_detail_surat_arsip(): void
    {
        $letter = Letter::where('letter_number', 'LPQ/PEM/017/07/2026')->firstOrFail();

        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.pengajuan.detail', $letter->id));

        $response->assertOk();
        $response->assertSee('Pemberitahuan Libur Nasional');
        // Surat archived menampilkan badge "Diarsipkan" (bukan "Ditolak")
        $response->assertSee('Diarsipkan');
    }
}