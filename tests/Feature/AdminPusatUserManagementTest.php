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

class AdminPusatUserManagementTest extends TestCase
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
     * Helper: buat user biasa (non admin pusat).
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

    public function test_admin_pusat_dapat_membuka_halaman_kelola_user(): void
    {
        $this->makeUser();

        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.users'));

        $response->assertOk();
        $response->assertSee('Kelola User');
        $response->assertSee('Tambah User');
        $response->assertSee('admin-pusat-users.css');
        $response->assertSee('Menampilkan 1 - 2 dari 2 data');
        $response->assertSee('um-table');
        $response->assertSee('userMenu');
    }

    public function test_halaman_kelola_user_menampilkan_sidebar_admin_pusat_yang_sama(): void
    {
        $response = $this->actingAs($this->adminPusat)->get(route('admin-pusat.users'));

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

        // Menu "User Management" harus aktif pada halaman ini
        $response->assertSeeInOrder(['nav-link active', 'User Management'], false);
    }

    public function test_admin_pusat_dapat_menambah_user_baru(): void
    {
        $response = $this->actingAs($this->adminPusat)->post(route('admin-pusat.users.store'), [
            'name' => 'Ahmad Fauzi',
            'email' => 'ahmad@rahman.ac.id',
            'phone' => '081200000001',
            'role_id' => $this->roleAdminDivisi->id,
            'division_id' => $this->lpq->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin-pusat.users'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'ahmad@rahman.ac.id',
            'division_id' => $this->lpq->id,
            'is_active' => true,
        ]);

        $created = User::where('email', 'ahmad@rahman.ac.id')->firstOrFail();
        $this->assertTrue(Hash::check('password123', $created->password));
    }

    public function test_user_baru_tanpa_centang_aktif_menjadi_nonaktif(): void
    {
        $this->actingAs($this->adminPusat)->post(route('admin-pusat.users.store'), [
            'name' => 'Ust. Fahmi',
            'email' => 'fahmi@rahman.or.id',
            'role_id' => $this->roleAdminDivisi->id,
            'division_id' => $this->lpq->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertDatabaseHas('users', [
            'email' => 'fahmi@rahman.or.id',
            'is_active' => false,
        ]);
    }

    public function test_email_duplikat_ditolak_saat_menambah_user(): void
    {
        $response = $this->actingAs($this->adminPusat)->post(route('admin-pusat.users.store'), [
            'name' => 'Duplikat',
            'email' => 'admin@test.com',
            'role_id' => $this->roleAdminDivisi->id,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users', ['name' => 'Duplikat']);
    }

    public function test_password_terlalu_pendek_ditolak(): void
    {
        $response = $this->actingAs($this->adminPusat)->post(route('admin-pusat.users.store'), [
            'name' => 'Password Pendek',
            'email' => 'pendek@rahman.or.id',
            'role_id' => $this->roleAdminDivisi->id,
            'password' => '123',
            'password_confirmation' => '123',
        ]);

        $response->assertSessionHasErrors('password');
    }

    public function test_admin_pusat_dapat_mengubah_data_user(): void
    {
        $user = $this->makeUser(['email' => 'budi@rahman.or.id', 'name' => 'Budi']);

        $response = $this->actingAs($this->adminPusat)->put(route('admin-pusat.users.update', $user), [
            'name' => 'Budi Santoso',
            'email' => 'budi@rahman.or.id',
            'phone' => '081200000002',
            'role_id' => $this->roleAdminPusat->id,
            'division_id' => '',
            'password' => '',
            'password_confirmation' => '',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('admin-pusat.users'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertSame('Budi Santoso', $user->name);
        $this->assertSame($this->roleAdminPusat->id, $user->role_id);
        $this->assertNull($user->division_id);
        $this->assertTrue(Hash::check('admin123', $user->password), 'Password lama harus tetap dipakai bila field password kosong.');
    }

    public function test_password_baru_ikut_berubah_saat_diisi(): void
    {
        $user = $this->makeUser();

        $this->actingAs($this->adminPusat)->put(route('admin-pusat.users.update', $user), [
            'name' => $user->name,
            'email' => $user->email,
            'role_id' => $user->role_id,
            'division_id' => $user->division_id,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
            'is_active' => '1',
        ]);

        $this->assertTrue(Hash::check('passwordbaru123', $user->fresh()->password));
    }

    public function test_email_sendiri_tidak_dianggap_duplikat_saat_update(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($this->adminPusat)->put(route('admin-pusat.users.update', $user), [
            'name' => 'Admin LPQ Baru',
            'email' => $user->email,
            'role_id' => $user->role_id,
            'division_id' => $user->division_id,
            'is_active' => '1',
        ]);

        $response->assertSessionHasNoErrors();
        $this->assertSame('Admin LPQ Baru', $user->fresh()->name);
    }

    public function test_admin_pusat_dapat_mengubah_status_aktif_user(): void
    {
        $user = $this->makeUser();

        // Nonaktifkan
        $this->actingAs($this->adminPusat)
            ->patch(route('admin-pusat.users.toggle-status', $user))
            ->assertSessionHas('success');

        $this->assertFalse($user->fresh()->is_active);

        // Aktifkan kembali
        $this->actingAs($this->adminPusat)
            ->patch(route('admin-pusat.users.toggle-status', $user))
            ->assertSessionHas('success');

        $this->assertTrue($user->fresh()->is_active);
    }

    public function test_admin_pusat_tidak_dapat_menonaktifkan_akun_sendiri(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->patch(route('admin-pusat.users.toggle-status', $this->adminPusat));

        $response->assertSessionHas('error');
        $this->assertTrue($this->adminPusat->fresh()->is_active);
    }

    public function test_admin_pusat_tidak_dapat_menghapus_akun_sendiri(): void
    {
        $response = $this->actingAs($this->adminPusat)
            ->delete(route('admin-pusat.users.destroy', $this->adminPusat));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->adminPusat->id]);
    }

    public function test_admin_pusat_dapat_menghapus_user_tanpa_data_terkait(): void
    {
        $user = $this->makeUser();

        $response = $this->actingAs($this->adminPusat)
            ->delete(route('admin-pusat.users.destroy', $user));

        $response->assertRedirect(route('admin-pusat.users'));
        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_user_yang_masih_punya_notulensi_tidak_dapat_dihapus(): void
    {
        $user = $this->makeUser();

        MeetingNote::create([
            'division_id' => $this->lpq->id,
            'created_by' => $user->id,
            'meeting_number' => '001/LPQ/IX/2026',
            'title' => 'Rapat Evaluasi',
            'meeting_date' => now()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'location' => 'Ruang Rapat',
            'attendees' => json_encode(['Admin LPQ']),
            'agenda' => 'Evaluasi',
            'discussion' => 'Pembahasan',
        ]);

        $response = $this->actingAs($this->adminPusat)
            ->delete(route('admin-pusat.users.destroy', $user));

        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $user->id]);
    }

    public function test_pencarian_dan_filter_role_bekerja(): void
    {
        $this->makeUser(['name' => 'Ahmad Fauzi', 'email' => 'ahmad@rahman.ac.id']);
        $this->makeUser(['name' => 'Siti Aleyah', 'email' => 'aleyah@rahman.or.id']);

        $search = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.users', ['search' => 'Siti']));

        $search->assertOk();
        $search->assertSee('Siti Aleyah');
        $search->assertDontSee('Ahmad Fauzi');

        $filter = $this->actingAs($this->adminPusat)
            ->get(route('admin-pusat.users', ['role' => $this->roleAdminPusat->id]));

        $filter->assertOk();
        $filter->assertSee('Admin Pusat');
        $filter->assertDontSee('aleyah@rahman.or.id');
    }

    public function test_role_selain_admin_pusat_tidak_dapat_mengakses_kelola_user(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get(route('admin-pusat.users'))->assertForbidden();
        $this->actingAs($user)->post(route('admin-pusat.users.store'), [])->assertForbidden();
    }
}

