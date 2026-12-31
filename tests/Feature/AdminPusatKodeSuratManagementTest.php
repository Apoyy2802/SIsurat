<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\Letter;
use App\Models\LetterCode;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\LetterCodeSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPusatKodeSuratManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminPusat;

    protected Division $lpq;

    protected Role $roleAdminDivisi;

    protected Role $roleAdminPusat;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
        $this->seed(DivisionSeeder::class);
        $this->seed(LetterCodeSeeder::class);

        $this->roleAdminDivisi = Role::where('name', 'admin_divisi')->firstOrFail();
        $this->roleAdminPusat = Role::where('name', 'admin_pusat')->firstOrFail();
        $this->lpq = Division::where('code', 'LPQ')->firstOrFail();

        $this->adminPusat = User::create([
            'role_id' => $this->roleAdminPusat->id,
            'division_id' => null,
            'name' => 'Admin Pusat',
            'email' => 'admin@test.com',
            'password' => Hash::make('admin123'),
            'is_active' => true,
        ]);
    }

    /**
     * Helper: buat user biasa (non admin pusat) pada divisi LPQ.
     */
    protected function makeUser(array $attributes = []): User
    {
        return User::create(array_merge([
            'role_id' => $this->roleAdminDivisi->id,
            'division_id' => $this->lpq->id,
            'name' => 'Admin LPQ',
            'email' => 'adminlpq@test.com',
            'phone' => '081234567891',
            'password' => Hash::make('admin123'),
            'is_active' => true,
        ], $attributes));
    }

    public function test_admin_pusat_dapat_membuka_halaman_kelola_kode_surat(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.kode-surat'));

        $response->assertOk();
        $response->assertSee('Kelola Kode Surat');
        $response->assertSee('Tambah Kode Surat');
        $response->assertSee('admin-pusat-kode-surat.css');
        $response->assertSee('Menampilkan 1 - 9 dari 9 data');
        $response->assertSee('ks-table');
        $response->assertSee('codeMenu');
    }

    public function test_halaman_kode_surat_menampilkan_sidebar_dengan_menu_kode_surat_aktif(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.kode-surat'));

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

        // Menu "Kode Surat" harus aktif pada halaman ini
        $response->assertSeeInOrder(['nav-link active', 'Kode Surat'], false);
    }

    public function test_admin_pusat_dapat_menambah_kode_surat_baru(): void
    {
        $response = $this->actingAs($this->adminPusat)->post(route('admin-pusat.kode-surat.store'), [
            'code' => 'lpq/brs',
            'name' => 'Surat Berita Acara LPQ',
            'division_id' => $this->lpq->id,
            'format' => '{code}/{number}/{month}/{year}',
            'description' => 'Kode untuk Surat Berita Acara LPQ',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin-pusat.kode-surat'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('letter_codes', [
            'code' => 'LPQ/BRS',
            'name' => 'Surat Berita Acara LPQ',
            'division_id' => $this->lpq->id,
            'format' => '{code}/{number}/{month}/{year}',
            'description' => 'Kode untuk Surat Berita Acara LPQ',
            'is_active' => true,
        ]);
    }

    public function test_kode_surat_baru_tanpa_centang_aktif_menjadi_nonaktif(): void
    {
        $this->actingAs($this->adminPusat)->post(route('admin-pusat.kode-surat.store'), [
            'code' => 'LPQ/MEMO',
            'name' => 'Surat Memo LPQ',
            'division_id' => $this->lpq->id,
            'format' => '{code}/{number}/{month}/{year}',
        ]);

        $this->assertDatabaseHas('letter_codes', [
            'code' => 'LPQ/MEMO',
            'is_active' => false,
        ]);
    }

    public function test_kode_duplikat_ditolak_saat_menambah_kode_surat(): void
    {
        $response = $this->actingAs($this->adminPusat)->post(route('admin-pusat.kode-surat.store'), [
            'code' => 'LPQ/SK',
            'name' => 'Kode Duplikat',
            'division_id' => $this->lpq->id,
            'format' => '{code}/{number}/{month}/{year}',
        ]);

        $response->assertSessionHasErrors('code');
        $this->assertDatabaseMissing('letter_codes', ['name' => 'Kode Duplikat']);
    }

    public function test_kode_lebih_dari_200_karakter_ditolak(): void
    {
        $response = $this->actingAs($this->adminPusat)->post(route('admin-pusat.kode-surat.store'), [
            'code' => str_repeat('A', 201),
            'name' => 'Kode Kebanyakan',
            'division_id' => $this->lpq->id,
            'format' => '{code}/{number}/{month}/{year}',
        ]);

        $response->assertSessionHasErrors('code');
        $this->assertDatabaseMissing('letter_codes', ['name' => 'Kode Kebanyakan']);
    }

    public function test_divisi_wajib_dipilih_saat_menambah_kode_surat(): void
    {
        $response = $this->actingAs($this->adminPusat)->post(route('admin-pusat.kode-surat.store'), [
            'code' => 'LPQ/TANPA',
            'name' => 'Kode Tanpa Divisi',
            'format' => '{code}/{number}/{month}/{year}',
        ]);

        $response->assertSessionHasErrors('division_id');
        $this->assertDatabaseMissing('letter_codes', ['code' => 'LPQ/TANPA']);
    }

    public function test_admin_pusat_dapat_mengubah_data_kode_surat(): void
    {
        $letterCode = LetterCode::where('code', 'LPQ/SK')->firstOrFail();

        $response = $this->actingAs($this->adminPusat)->put(route('admin-pusat.kode-surat.update', $letterCode), [
            'code' => 'LPQ/SK',
            'name' => 'Surat Keputusan LPQ (Baru)',
            'division_id' => $this->lpq->id,
            'format' => '{code}/{number:04}/{month}/{year}',
            'description' => 'Deskripsi diperbarui kode surat',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin-pusat.kode-surat'));
        $response->assertSessionHas('success');

        $letterCode->refresh();
        $this->assertSame('Surat Keputusan LPQ (Baru)', $letterCode->name);
        $this->assertSame('{code}/{number:04}/{month}/{year}', $letterCode->format);
        $this->assertSame('Deskripsi diperbarui kode surat', $letterCode->description);
        $this->assertTrue($letterCode->is_active);
    }

    public function test_kode_sendiri_tidak_dianggap_duplikat_saat_update(): void
    {
        $letterCode = LetterCode::where('code', 'LPQ/UND')->firstOrFail();

        $response = $this->actingAs($this->adminPusat)->put(route('admin-pusat.kode-surat.update', $letterCode), [
            'code' => 'LPQ/UND',
            'name' => 'Surat Undangan LPQ',
            'division_id' => $this->lpq->id,
            'format' => '{code}/{number}/{month}/{year}',
        ]);

        $response->assertRedirect(route('admin-pusat.kode-surat'));
        $response->assertSessionHas('success');
    }

    public function test_kode_surat_lain_ditolak_saat_update(): void
    {
        $letterCode = LetterCode::where('code', 'LPQ/UND')->firstOrFail();

        $response = $this->actingAs($this->adminPusat)->put(route('admin-pusat.kode-surat.update', $letterCode), [
            'code' => 'SAQ/SK',
            'name' => 'Surat Undangan LPQ',
            'division_id' => $this->lpq->id,
            'format' => '{code}/{number}/{month}/{year}',
        ]);

        $response->assertSessionHasErrors('code');
    }

    public function test_toggle_status_kode_surat_bekerja(): void
    {
        $letterCode = LetterCode::where('code', 'LPQ/SK')->firstOrFail();

        $this->actingAs($this->adminPusat)
            ->patch(route('admin-pusat.kode-surat.toggle-status', $letterCode))
            ->assertSessionHas('success');

        $this->assertFalse($letterCode->fresh()->is_active);

        $this->actingAs($this->adminPusat)
            ->patch(route('admin-pusat.kode-surat.toggle-status', $letterCode))
            ->assertSessionHas('success');

        $this->assertTrue($letterCode->fresh()->is_active);
    }

    public function test_admin_pusat_dapat_menghapus_kode_surat_tanpa_surat(): void
    {
        $letterCode = LetterCode::create([
            'division_id' => $this->lpq->id,
            'code' => 'LPQ/ARSIP',
            'name' => 'Surat Arsip LPQ',
            'description' => null,
            'format' => '{code}/{number}/{month}/{year}',
            'last_number' => 0,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->adminPusat)
            ->delete(route('admin-pusat.kode-surat.destroy', $letterCode));

        $response->assertRedirect(route('admin-pusat.kode-surat'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('letter_codes', ['id' => $letterCode->id]);
    }

    public function test_kode_surat_yang_masih_dipakai_surat_tidak_dapat_dihapus(): void
    {
        $letterCode = LetterCode::where('code', 'LPQ/SK')->firstOrFail();

        Letter::create([
            'letter_number' => 'LPQ/SK/099/09/2026',
            'letter_code_id' => $letterCode->id,
            'division_id' => $this->lpq->id,
            'created_by' => $this->adminPusat->id,
            'type' => 'outgoing',
            'subject' => 'Surat Uji Coba Guard Kode Surat',
            'content' => 'Isi surat uji coba untuk pengujian guard penghapusan kode surat.',
            'sender' => 'Admin Pusat',
            'recipient' => 'Kepala Divisi LPQ',
            'letter_date' => now()->toDateString(),
            'status' => 'draft',
        ]);

        $response = $this->actingAs($this->adminPusat)
            ->delete(route('admin-pusat.kode-surat.destroy', $letterCode));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('letter_codes', ['id' => $letterCode->id]);
    }

    public function test_pencarian_dan_filter_divisi_serta_status_bekerja(): void
    {
        $search = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.kode-surat', ['search' => 'Pemberitahuan']));

        $search->assertOk();
        $search->assertSee('Surat Pemberitahuan LPQ');
        $search->assertDontSee('Surat Undangan LPQ');

        $saq = Division::where('code', 'SAQ')->firstOrFail();

        $filterDivision = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.kode-surat', ['division' => $saq->id]));

        $filterDivision->assertOk();
        $filterDivision->assertSee('Surat Keputusan SAQ');
        $filterDivision->assertDontSee('Surat Keputusan LPQ');

        // Nonaktifkan satu kode, lalu filter status=inactive
        LetterCode::where('code', 'PTD/PEM')->firstOrFail()->update(['is_active' => false]);

        $filterStatus = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.kode-surat', ['status' => 'inactive']));

        $filterStatus->assertOk();
        $filterStatus->assertSee('Surat Pemberitahuan PTD');
        $filterStatus->assertDontSee('Surat Undangan LPQ');
    }

    public function test_role_selain_admin_pusat_tidak_dapat_mengakses_kelola_kode_surat(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get(route('admin-pusat.kode-surat'))->assertForbidden();
        $this->actingAs($user)->post(route('admin-pusat.kode-surat.store'), [])->assertForbidden();
    }
}