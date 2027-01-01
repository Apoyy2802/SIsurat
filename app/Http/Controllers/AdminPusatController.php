<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\LetterApproval;
use App\Models\Division;
use App\Models\User;
use App\Models\MeetingNote;
use App\Models\MeetingFollowUp;
use App\Models\Role;
use App\Models\LetterCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminPusatController extends Controller
{
    /**
     * Display dashboard for Admin Pusat.
     *
     * @return View
     */
    public function dashboard(): View
    {
        // Total Surat Masuk & Keluar
        $totalIncoming = Letter::where('type', 'incoming')->count();
        $totalOutgoing = Letter::where('type', 'outgoing')->count();

        // Surat Menunggu Persetujuan
        $pendingApprovals = Letter::whereIn('status', ['pending', 'submitted'])->count();

        // Divisi Aktif
        $activeDivisions = Division::where('is_active', true)->count();

        // Statistik Per Divisi
        $divisionStats = Division::withCount([
            'letters as incoming_count' => function($q) {
                $q->where('type', 'incoming');
            },
            'letters as outgoing_count' => function($q) {
                $q->where('type', 'outgoing');
            },
            'letters as pending_count' => function($q) {
                $q->whereIn('status', ['pending', 'submitted']);
            }
        ])->get();

        // Surat per Status
        $lettersByStatus = Letter::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status');

        // Aktivitas Sistem Terbaru (gabungan dari berbagai aktivitas)
        $recentActivities = collect();

        // Surat terbaru
        $recentLetters = Letter::with(['creator', 'division'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($letter) {
                return [
                    'type' => 'letter',
                    'user' => $letter->creator->name,
                    'action' => 'Membuat surat ' . $letter->letter_number,
                    'time' => $letter->created_at,
                    'division' => $letter->division->code
                ];
            });

        // Notulen terbaru
        $recentMeetings = MeetingNote::with(['creator', 'division'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get()
            ->map(function($meeting) {
                return [
                    'type' => 'meeting',
                    'user' => $meeting->creator->name,
                    'action' => 'Membuat notulen rapat',
                    'time' => $meeting->created_at,
                    'division' => $meeting->division->code
                ];
            });

        $recentActivities = $recentLetters->concat($recentMeetings)
            ->sortByDesc('time')
            ->take(10);

        return view('admin-pusat.dashboard', compact(
            'totalIncoming',
            'totalOutgoing',
            'pendingApprovals',
            'activeDivisions',
            'divisionStats',
            'lettersByStatus',
            'recentActivities'
        ));
    }

    // Methods untuk surat dan notulensi sudah dipindahkan ke:
    // - AdminPusatSuratController
    // - AdminPusatNotulensiController

    /**
     * Display list of users (User Management).
     */
    public function users(Request $request): View
    {
        $query = User::with(['role', 'division']);

        // Search by name, email, atau phone
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Filter role
        if ($request->filled('role')) {
            $query->where('role_id', $request->get('role'));
        }

        // Filter divisi
        if ($request->filled('division')) {
            $query->where('division_id', $request->get('division'));
        }

        // Filter status aktif / nonaktif
        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        $users = $query->orderBy('role_id')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $roles = Role::orderBy('display_name')->get();
        $divisions = Division::where('is_active', true)->orderBy('code')->get();

        return view('admin-pusat.users', compact('users', 'roles', 'divisions'));
    }

    /**
     * Store a newly created user.
     */
    public function storeUser(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'phone' => 'nullable|string|max:20',
            'role_id' => 'required|exists:roles,id',
            'division_id' => 'nullable|exists:divisions,id',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role_id' => $validated['role_id'],
            'division_id' => $validated['division_id'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin-pusat.users')
            ->with('success', 'User baru berhasil ditambahkan!');
    }

    /**
     * Update the specified user.
     */
    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phone' => 'nullable|string|max:20',
            'role_id' => 'required|exists:roles,id',
            'division_id' => 'nullable|exists:divisions,id',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Admin Pusat tidak boleh menurunkan role / menonaktifkan akunnya sendiri
        if ($user->id === Auth::id()) {
            if (! $request->boolean('is_active')) {
                return redirect()->back()
                    ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri!');
            }

            if ((int) $validated['role_id'] !== (int) $user->role_id) {
                return redirect()->back()
                    ->with('error', 'Anda tidak dapat mengubah role akun Anda sendiri!');
            }
        }

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'role_id' => $validated['role_id'],
            'division_id' => $validated['division_id'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);

        return redirect()->route('admin-pusat.users')
            ->with('success', 'Data user berhasil diperbarui!');
    }

    /**
     * Toggle is_active status of the specified user.
     */
    public function toggleUserStatus(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri!');
        }

        $user->update(['is_active' => ! $user->is_active]);

        return redirect()->back()->with(
            'success',
            $user->is_active
                ? 'User berhasil diaktifkan!'
                : 'User berhasil dinonaktifkan!'
        );
    }

    /**
     * Remove the specified user.
     */
    public function destroyUser(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->back()
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri!');
        }

        // Foreign key pada tabel surat/notulensi/tindak lanjut memakai "restrict",
        // jadi user yang masih punya data terkait tidak boleh dihapus.
        $relatedRecords = $user->letters()->count()
            + $user->letterApprovals()->count()
            + $user->meetingNotes()->count()
            + $user->assignedFollowUps()->count()
            + $user->createdFollowUps()->count()
            + $user->archives()->count();

        if ($relatedRecords > 0) {
            return redirect()->back()
                ->with('error', 'User tidak dapat dihapus karena masih memiliki data surat, notulensi, atau tindak lanjut. Silakan nonaktifkan user tersebut.');
        }

        $user->delete();

        return redirect()->route('admin-pusat.users')
            ->with('success', 'User berhasil dihapus!');
    }

    /**
     * Display list of divisions (Kelola Divisi).
     */
    public function divisions(Request $request): View
    {
        $query = Division::query()->withCount('users');

        // Search by code, name, or description
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter status aktif / nonaktif
        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        $divisions = $query->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        return view('admin-pusat.divisions', compact('divisions'));
    }

    /**
     * Store a newly created division.
     */
    public function storeDivision(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:20|unique:divisions,code',
            'name' => 'required|string|max:255|unique:divisions,name',
            'description' => 'nullable|string|max:1000',
        ], [
            'code.unique' => 'Kode divisi sudah digunakan.',
            'name.unique' => 'Nama divisi sudah digunakan.',
        ]);

        Division::create([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin-pusat.divisi')
            ->with('success', 'Divisi baru berhasil ditambahkan!');
    }

    /**
     * Update the specified division.
     */
    public function updateDivision(Request $request, Division $division): RedirectResponse
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('divisions', 'code')->ignore($division->id),
            ],
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('divisions', 'name')->ignore($division->id),
            ],
            'description' => 'nullable|string|max:1000',
        ], [
            'code.unique' => 'Kode divisi sudah digunakan.',
            'name.unique' => 'Nama divisi sudah digunakan.',
        ]);

        $division->update([
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin-pusat.divisi')
            ->with('success', 'Data divisi berhasil diperbarui!');
    }

    /**
     * Toggle is_active status of the specified division.
     */
    public function toggleDivisionStatus(Division $division): RedirectResponse
    {
        $division->update(['is_active' => ! $division->is_active]);

        return redirect()->back()->with(
            'success',
            $division->is_active
                ? 'Divisi berhasil diaktifkan!'
                : 'Divisi berhasil dinonaktifkan!'
        );
    }

    /**
     * Remove the specified division.
     */
    public function destroyDivision(Division $division): RedirectResponse
    {
        // Foreign key pada tabel user/surat/notulensi memakai "restrict",
        // jadi divisi yang masih punya data terkait tidak boleh dihapus.
        $relatedRecords = $division->users()->count()
            + $division->letters()->count()
            + $division->meetingNotes()->count();

        // Kode surat ikut terhapus (cascade) bersama divisinya, tetapi kode
        // yang masih dipakai surat tidak boleh ikut terhapus (FK restrict).
        $usedLetterCodes = $division->letterCodes()->whereHas('letters')->count();

        if ($relatedRecords > 0 || $usedLetterCodes > 0) {
            return redirect()->back()
                ->with('error', 'Divisi tidak dapat dihapus karena masih memiliki data user, surat, atau notulensi. Silakan nonaktifkan divisi tersebut.');
        }

        $division->delete();

        return redirect()->route('admin-pusat.divisi')
            ->with('success', 'Divisi berhasil dihapus!');
    }

    /**
     * Display list of letter codes (Kelola Kode Surat).
     */
    public function letterCodes(Request $request): View
    {
        $query = LetterCode::query()->with('division')->withCount('letters');

        // Search by code, name, or description
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by division
        if ($request->filled('division')) {
            $query->where('division_id', $request->get('division'));
        }

        // Filter status aktif / nonaktif
        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        $letterCodes = $query->orderBy('division_id')->orderBy('code')
            ->paginate(10)
            ->withQueryString();

        $divisions = Division::orderBy('name')->get();

        return view('admin-pusat.letter-codes', compact('letterCodes', 'divisions'));
    }

    /**
     * Store a newly created letter code.
     */
    public function storeLetterCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => 'required|string|max:200|unique:letter_codes,code',
            'name' => 'required|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'format' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ], [
            'code.unique' => 'Kode surat sudah digunakan.',
        ]);

        LetterCode::create([
            'division_id' => $validated['division_id'],
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'format' => trim($validated['format']),
            'description' => $validated['description'] ?? null,
            'last_number' => 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin-pusat.kode-surat')
            ->with('success', 'Kode surat baru berhasil ditambahkan!');
    }

    /**
     * Update the specified letter code.
     */
    public function updateLetterCode(Request $request, LetterCode $letterCode): RedirectResponse
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:200',
                Rule::unique('letter_codes', 'code')->ignore($letterCode->id),
            ],
            'name' => 'required|string|max:255',
            'division_id' => 'required|exists:divisions,id',
            'format' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ], [
            'code.unique' => 'Kode surat sudah digunakan.',
        ]);

        $letterCode->update([
            'division_id' => $validated['division_id'],
            'code' => strtoupper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'format' => trim($validated['format']),
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin-pusat.kode-surat')
            ->with('success', 'Kode surat berhasil diperbarui!');
    }

    /**
     * Toggle is_active status of the specified letter code.
     */
    public function toggleLetterCodeStatus(LetterCode $letterCode): RedirectResponse
    {
        $letterCode->update(['is_active' => ! $letterCode->is_active]);

        return redirect()->back()->with(
            'success',
            $letterCode->is_active
                ? 'Kode surat berhasil diaktifkan!'
                : 'Kode surat berhasil dinonaktifkan!'
        );
    }

    /**
     * Remove the specified letter code.
     */
    public function destroyLetterCode(LetterCode $letterCode): RedirectResponse
    {
        // FK letters.letter_code_id memakai "restrict", jadi kode surat yang
        // masih dipakai surat tidak boleh dihapus.
        if ($letterCode->letters()->exists()) {
            return redirect()->back()
                ->with('error', 'Kode surat tidak dapat dihapus karena masih dipakai oleh surat yang sudah ada. Silakan nonaktifkan kode surat tersebut.');
        }

        $letterCode->delete();

        return redirect()->route('admin-pusat.kode-surat')
            ->with('success', 'Kode surat berhasil dihapus!');
    }



    /**
     * Display settings page.
     */
    public function settings(): View
    {
        $user = Auth::user();
        return view('admin-pusat.settings', compact('user'));
    }

    /**
     * Update user settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'bio' => 'nullable|string|max:500',
        ]);

        $user->update($validated);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update user password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $user->password)) {
            return redirect()->back()->withErrors(['current_password' => 'Password lama tidak sesuai!']);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->back()->with('success', 'Password berhasil diubah!');
    }

    /**
     * Display roles list.
     */
    public function roles(): View
    {
        $roles = Role::withCount('users')->orderBy('name')->get();
        return view('admin-pusat.roles', compact('roles'));
    }

    /**
     * Store new role.
     */
    public function storeRole(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        Role::create($validated);

        return redirect()->back()->with('success', 'Role berhasil ditambahkan!');
    }

    /**
     * Update role.
     */
    public function updateRole(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|unique:roles,name,' . $role->id . '|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $role->update($validated);

        return redirect()->back()->with('success', 'Role berhasil diperbarui!');
    }

    /**
     * Delete role.
     */
    public function destroyRole(Role $role): RedirectResponse
    {
        // Check if role has users
        if ($role->users()->count() > 0) {
            return redirect()->back()->withErrors(['error' => 'Role tidak dapat dihapus karena masih digunakan oleh user!']);
        }

        $role->delete();

        return redirect()->back()->with('success', 'Role berhasil dihapus!');
    }
}
