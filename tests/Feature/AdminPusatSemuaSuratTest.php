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

class AdminPusatSemuaSuratTest extends TestCase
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

    public function test_admin_pusat_dapat_membuka_halaman_semua_surat(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.semua-surat'));

        $response->assertOk();
        $response->assertSee('Semua Surat');
        $response->assertSee('admin-pusat-semua-surat.css');
        $response->assertSee('Menampilkan 1 - 10 dari 17 data');
        $response->assertSee('ss-table');
        $response->assertSee('Cari nomor surat atau perihal...');
        $response->assertSee('ss-type t-incoming');
        $response->assertSee('ss-status s-approved');
        // Kolom aksi menautkan ke detail surat (Pengajuan Surat)
        $response->assertSee('/admin-pusat/pengajuan/', false);
    }

    public function test_halaman_semua_surat_menampilkan_sidebar_dengan_menu_semua_surat_aktif(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.semua-surat'));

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

        // Menu "Semua Surat" harus aktif pada halaman ini
        $response->assertSeeInOrder(['nav-link active', 'Semua Surat'], false);
    }

    public function test_pencarian_berdasarkan_nomor_surat_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.semua-surat', ['search' => 'LPQ/SK/001']));

        $response->assertOk();
        $response->assertSee('Permohonan Upgrade Server Database');
        $response->assertSee('dari 1 data');
        $response->assertDontSee('Undangan Rapat Koordinasi Bulanan');
    }

    public function test_pencarian_berdasarkan_perihal_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.semua-surat', ['search' => 'Workshop']));

        $response->assertOk();
        $response->assertSee('Undangan Workshop Peningkatan Kualitas');
        $response->assertSee('dari 1 data');
        $response->assertDontSee('Permohonan Upgrade Server Database');
    }

    public function test_filter_divisi_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.semua-surat', ['division' => $this->lpq->id]));

        $response->assertOk();
        $response->assertSee('dari 11 data');
        $response->assertSee('Permohonan Upgrade Server Database');
        $response->assertDontSee('Keputusan Perubahan SOP'); // surat SAQ
    }

    public function test_filter_tipe_surat_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.semua-surat', ['type' => 'outgoing']));

        $response->assertOk();
        $response->assertSee('dari 7 data');
        $response->assertSee('Pengajuan Pembelian Peralatan IT'); // surat keluar
        $response->assertDontSee('Permohonan Upgrade Server Database'); // surat masuk
    }

    public function test_filter_status_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.semua-surat', ['status' => 'archived']));

        $response->assertOk();
        $response->assertSee('dari 3 data');
        $response->assertSee('Laporan Kinerja Bulan Juli 2026');
        $response->assertDontSee('Permohonan Upgrade Server Database');
    }

    public function test_filter_kombinasi_divisi_dan_tipe_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.semua-surat', [
            'division' => $this->lpq->id,
            'type' => 'outgoing',
        ]));

        $response->assertOk();
        $response->assertSee('dari 4 data');
        $response->assertSee('Pengajuan Pembelian Peralatan IT');
        $response->assertDontSee('Draft Keputusan Alokasi Budget'); // surat PTD
    }

    public function test_paginasi_halaman_kedua_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.semua-surat', ['page' => 2]));

        $response->assertOk();
        $response->assertSee('Menampilkan 11 - 17 dari 17 data');
        $response->assertSee('Laporan Kinerja Bulan Juli 2026');
    }

    public function test_empty_state_muncul_ketika_tidak_ada_hasil(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.semua-surat', ['search' => 'tidak-ada-surat-ini']));

        $response->assertOk();
        $response->assertSee('Belum ada surat');
        $response->assertSee('Tidak ada surat yang sesuai dengan filter yang dipilih.');
        $response->assertSee('Menampilkan 0 - 0 dari 0 data');
    }

    public function test_filter_nilai_tidak_valid_diabaikan(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.semua-surat', [
            'type' => 'bukan-tipe',
            'status' => 'bukan-status',
        ]));

        $response->assertOk();
        // Filter tidak valid tidak di-apply, seluruh 17 surat tetap tampil
        $response->assertSee('dari 17 data');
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

        $response = $this->actingAs($user)->get(route('admin-pusat.semua-surat'));

        $response->assertForbidden();
    }

    public function test_tombol_lihat_membuka_detail_surat(): void
    {
        $letter = Letter::where('letter_number', 'LPQ/PEM/011/09/2026')->firstOrFail();

        $response = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.pengajuan.detail', $letter->id));

        $response->assertOk();
        $response->assertSee('Pemberitahuan Perubahan Jadwal');
    }
}