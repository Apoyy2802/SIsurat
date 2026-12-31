<?php

namespace Tests\Feature;

use App\Models\Division;
use App\Models\MeetingNote;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminPusatDivisiManagementTest extends TestCase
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

    public function test_admin_pusat_dapat_membuka_halaman_kelola_divisi(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.divisi'));

        $response->assertOk();
        $response->assertSee('Kelola Divisi');
        $response->assertSee('Tambah Divisi');
        $response->assertSee('admin-pusat-divisi.css');
        $response->assertSee('Menampilkan 1 - 3 dari 3 data');
        $response->assertSee('dv-table');
        $response->assertSee('divisionMenu');
    }

    public function test_halaman_kelola_divisi_menampilkan_sidebar_dengan_menu_divisi_aktif(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.divisi'));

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

        // Menu "Divisi" harus aktif pada halaman ini
        $response->assertSeeInOrder(['nav-link active', 'Divisi'], false);
    }

    public function test_admin_pusat_dapat_menambah_divisi_baru(): void
    {
        $response = $this->actingAs($this->adminPusat)->post(route('admin-pusat.divisi.store'), [
            'code' => 'BMT',
            'name' => 'Badan Mitra Talenta',
            'description' => 'Divisi yang mengelola pengembangan talenta',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin-pusat.divisi'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('divisions', [
            'code' => 'BMT',
            'name' => 'Badan Mitra Talenta',
            'description' => 'Divisi yang mengelola pengembangan talenta',
            'is_active' => true,
        ]);
    }

    public function test_kode_divisi_dinormalisasi_huruf_besar_saat_disimpan(): void
    {
        $this->actingAs($this->adminPusat)->post(route('admin-pusat.divisi.store'), [
            'code' => 'bmt2',
            'name' => 'Divisi Huruf Kecil',
        ]);

        $this->assertDatabaseHas('divisions', ['code' => 'BMT2']);
    }

    public function test_divisi_baru_tanpa_centang_aktif_menjadi_nonaktif(): void
    {
        $this->actingAs($this->adminPusat)->post(route('admin-pusat.divisi.store'), [
            'code' => 'MTR',
            'name' => 'Divisi Materi',
        ]);

        $this->assertDatabaseHas('divisions', [
            'code' => 'MTR',
            'is_active' => false,
        ]);
    }

    public function test_kode_duplikat_ditolak_saat_menambah_divisi(): void
    {
        $response = $this->actingAs($this->adminPusat)->post(route('admin-pusat.divisi.store'), [
            'code' => 'LPQ',
            'name' => 'Divisi Duplikat Kode',
        ]);

        $response->assertSessionHasErrors('code');
        $this->assertDatabaseMissing('divisions', ['name' => 'Divisi Duplikat Kode']);
    }

    public function test_nama_duplikat_ditolak_saat_menambah_divisi(): void
    {
        $response = $this->actingAs($this->adminPusat)->post(route('admin-pusat.divisi.store'), [
            'code' => 'XYZ',
            'name' => 'Lembaga Pendidikan Al-Quran',
        ]);

        $response->assertSessionHasErrors('name');
        $this->assertDatabaseMissing('divisions', ['code' => 'XYZ']);
    }

    public function test_admin_pusat_dapat_mengubah_data_divisi(): void
    {
        $response = $this->actingAs($this->adminPusat)->put(route('admin-pusat.divisi.update', $this->lpq), [
            'code' => 'LPQ',
            'name' => 'Lembaga Pendidikan Al-Quran (Baru)',
            'description' => 'Deskripsi diperbarui',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin-pusat.divisi'));
        $response->assertSessionHas('success');

        $this->lpq->refresh();
        $this->assertSame('Lembaga Pendidikan Al-Quran (Baru)', $this->lpq->name);
        $this->assertSame('Deskripsi diperbarui', $this->lpq->description);
        $this->assertTrue($this->lpq->is_active);
    }

    public function test_kode_sendiri_tidak_dianggap_duplikat_saat_update(): void
    {
        $response = $this->actingAs($this->adminPusat)->put(route('admin-pusat.divisi.update', $this->lpq), [
            'code' => 'LPQ',
            'name' => 'Lembaga Pendidikan Al-Quran',
            'description' => null,
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin-pusat.divisi'));
        $response->assertSessionHas('success');
    }

    public function test_kode_divisi_lain_ditolak_saat_update(): void
    {
        $response = $this->actingAs($this->adminPusat)->put(route('admin-pusat.divisi.update', $this->lpq), [
            'code' => 'SAQ',
            'name' => 'Lembaga Pendidikan Al-Quran',
        ]);

        $response->assertSessionHasErrors('code');
    }

    public function test_toggle_status_divisi_bekerja(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->patch(route('admin-pusat.divisi.toggle-status', $this->lpq));

        $response->assertSessionHas('success');
        $this->assertFalse($this->lpq->fresh()->is_active);

        $this->actingAs($this->adminPusat)
            ->patch(route('admin-pusat.divisi.toggle-status', $this->lpq))
            ->assertSessionHas('success');

        $this->assertTrue($this->lpq->fresh()->is_active);
    }

    public function test_admin_pusat_dapat_menghapus_divisi_tanpa_data_terkait(): void
    {
        $division = Division::create([
            'code' => 'BRS',
            'name' => 'Divisi Bersih',
            'description' => null,
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->adminPusat)
            ->delete(route('admin-pusat.divisi.destroy', $division));

        $response->assertRedirect(route('admin-pusat.divisi'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('divisions', ['id' => $division->id]);
    }

    public function test_divisi_dengan_user_tidak_dapat_dihapus(): void
    {
        $this->makeUser();

        $response = $this->actingAs($this->adminPusat)
            ->delete(route('admin-pusat.divisi.destroy', $this->lpq));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('divisions', ['id' => $this->lpq->id]);
    }

    public function test_divisi_dengan_notulensi_tidak_dapat_dihapus(): void
    {
        $division = Division::create([
            'code' => 'NTL',
            'name' => 'Divisi Notulensi',
            'description' => null,
            'is_active' => true,
        ]);

        MeetingNote::create([
            'division_id' => $division->id,
            'created_by' => $this->adminPusat->id,
            'meeting_number' => '001/NTL/IX/2026',
            'title' => 'Rapat Koordinasi',
            'meeting_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'location' => 'Ruang Rapat',
            'attendees' => json_encode(['Admin Pusat']),
            'agenda' => 'Koordinasi',
            'discussion' => 'Pembahasan',
        ]);

        $response = $this->actingAs($this->adminPusat)
            ->delete(route('admin-pusat.divisi.destroy', $division));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('divisions', ['id' => $division->id]);
    }

    public function test_pencarian_dan_filter_status_bekerja(): void
    {
        $search = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.divisi', ['search' => 'PTD']));

        $search->assertOk();
        $search->assertSee('Divisi PTD Ar Rahman');
        $search->assertDontSee('Divisi yang mengelola Sekolah Alam Quran');

        // Nonaktifkan LPQ, lalu filter status=inactive
        $this->lpq->update(['is_active' => false]);

        $filter = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.divisi', ['status' => 'inactive']));

        $filter->assertOk();
        $filter->assertSee('Divisi yang mengelola pendidikan Al-Quran');
        $filter->assertDontSee('Divisi yang mengelola Sekolah Alam Quran');
    }

    public function test_role_selain_admin_pusat_tidak_dapat_mengakses_kelola_divisi(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get(route('admin-pusat.divisi'))->assertForbidden();
        $this->actingAs($user)->post(route('admin-pusat.divisi.store'), [])->assertForbidden();
    }
}