<?php

use App\Http\Controllers\AdminDivisiController;
use App\Http\Controllers\AdminDivisiSuratController;
use App\Http\Controllers\AdminDivisiNotulensiController;
use App\Http\Controllers\AdminPusatController;
use App\Http\Controllers\AdminPusatSuratController;
use App\Http\Controllers\AdminPusatNotulensiController;
use App\Http\Controllers\AtasanDivisiController;
use App\Http\Controllers\AtasanDivisiSuratController;
use App\Http\Controllers\AtasanDivisiNotulensiController;
use App\Http\Controllers\AuthController;
use App\Models\Letter;
use App\Models\StoredFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes (Guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Logout Route (Authenticated only)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Letter Verification Route (Public - untuk scan QR code)
Route::get('/letter/verify/{letter}', function (Letter $letter) {
    $letter->load(['division', 'letterCode', 'creator', 'approvals.approver']);

    return view('public.letter-verify', compact('letter'));
})->name('letter.verify');

// Serve uploaded attachments and generated QR codes from DB/storage on serverless platforms
Route::get('/storage/{path}', function (string $path) {
    $normalized = ltrim($path, '/');
    if ($normalized === '' || str_contains($normalized, '..')) {
        abort(404);
    }

    if (StoredFile::getContent($normalized)) {
        return StoredFile::inlineResponse($normalized);
    }

    if (str_starts_with($normalized, 'qrcodes/')) {
        $letter = Letter::where('qr_code', $normalized)
            ->whereIn('status', ['approved', 'archived'])
            ->first();

        if ($letter) {
            StoredFile::generateAndStoreLetterQr($letter);

            return StoredFile::inlineResponse($normalized);
        }
    }

    abort(404, 'File tidak ditemukan');
})->where('path', '.*')->name('storage.serve');

// Production Health & Database Proof Endpoint
Route::get('/health', function () {
    $driver = config('database.default');

    try {
        DB::connection()->getPdo();
        $actualDriver = DB::connection()->getDriverName();
        $tablesReady = Schema::hasTable('users') && Schema::hasTable('letters');

        $counts = null;
        $latestLetter = null;

        if ($tablesReady) {
            $counts = [
                'roles' => DB::table('roles')->count(),
                'divisions' => DB::table('divisions')->count(),
                'letter_codes' => DB::table('letter_codes')->count(),
                'users' => DB::table('users')->count(),
                'letters' => DB::table('letters')->count(),
                'letter_approvals' => DB::table('letter_approvals')->count(),
                'meeting_notes' => DB::table('meeting_notes')->count(),
                'meeting_follow_ups' => DB::table('meeting_follow_ups')->count(),
                'stored_files' => Schema::hasTable('stored_files') ? DB::table('stored_files')->count() : 0,
            ];

            $latest = Letter::latest('id')->first(['id', 'letter_number', 'status', 'created_at']);
            if ($latest) {
                $latestLetter = [
                    'id' => $latest->id,
                    'letter_number' => $latest->letter_number,
                    'status' => $latest->status,
                    'created_at' => $latest->created_at?->toIso8601String(),
                ];
            }
        }

        return response()->json([
            'ok' => true,
            'app' => config('app.name'),
            'env' => config('app.env'),
            'database' => [
                'connected' => true,
                'configured_connection' => $driver,
                'driver' => $actualDriver,
                'tables_ready' => $tablesReady,
            ],
            'counts' => $counts,
            'latest_letter' => $latestLetter,
            'timestamp' => now()->toIso8601String(),
        ]);
    } catch (\Throwable $e) {
        $dbEnvKeys = array_values(array_unique(array_filter(
            array_merge(array_keys($_ENV), array_keys($_SERVER)),
            fn ($k) => is_string($k) && (
                str_starts_with($k, 'DB_')
                || str_starts_with($k, 'DATABASE_')
                || str_starts_with($k, 'POSTGRES_')
            )
        )));
        sort($dbEnvKeys);

        return response()->json([
            'ok' => false,
            'app' => config('app.name'),
            'env' => config('app.env'),
            'database' => [
                'connected' => false,
                'configured_connection' => $driver,
                'configured_host' => config("database.connections.{$driver}.host"),
                'configured_port' => config("database.connections.{$driver}.port"),
                'has_url' => ! empty(config("database.connections.{$driver}.url")),
                'db_env_keys_present' => $dbEnvKeys,
                'error' => $e->getMessage(),
            ],
            'timestamp' => now()->toIso8601String(),
        ], 500);
    }
})->name('health.db');

// One-time token-protected database migration & initial seeding endpoint for Vercel
Route::match(['GET', 'POST'], '/system/setup', function (Request $request) {
    $expectedToken = (string) (config('app.setup_token') ?? '');
    if ($expectedToken === '') {
        abort(404);
    }

    $providedToken = (string) ($request->header('X-Setup-Token') ?: $request->query('token', ''));
    if ($providedToken === '' || ! hash_equals($expectedToken, $providedToken)) {
        return response()->json(['ok' => false, 'message' => 'Invalid setup token'], 403);
    }

    Artisan::call('migrate', ['--force' => true]);
    $migrateOutput = trim(Artisan::output());

    $seeded = false;
    $seedOutput = null;
    if (Schema::hasTable('users') && DB::table('users')->count() === 0) {
        Artisan::call('db:seed', ['--force' => true]);
        $seedOutput = trim(Artisan::output());
        $seeded = true;
    }

    return response()->json([
        'ok' => true,
        'migrated' => true,
        'seeded' => $seeded,
        'migrate_output' => $migrateOutput,
        'seed_output' => $seedOutput,
        'counts' => [
            'users' => DB::table('users')->count(),
            'divisions' => DB::table('divisions')->count(),
            'letter_codes' => DB::table('letter_codes')->count(),
            'letters' => DB::table('letters')->count(),
        ],
    ]);
})->name('system.setup');

// TEST ROUTE - HAPUS SETELAH BERHASIL
Route::get('/test-atasan', function() {
    return 'TEST ATASAN DIVISI JALAN!';
});

// Admin Pusat Routes
Route::middleware(['auth', 'active.user', 'role:admin_pusat'])->prefix('admin-pusat')->name('admin-pusat.')->group(function () {
    Route::get('/dashboard', [AdminPusatController::class, 'dashboard'])->name('dashboard');
    
    // Pengajuan Surat Routes (AdminPusatSuratController)
    Route::get('/pengajuan', [AdminPusatSuratController::class, 'approvals'])->name('pengajuan');
    Route::get('/pengajuan/{letter}', [AdminPusatSuratController::class, 'approvalDetail'])->name('pengajuan.detail');
    Route::post('/pengajuan/{letter}/approve', [AdminPusatSuratController::class, 'approveLetter'])->name('pengajuan.approve');
    Route::post('/pengajuan/{letter}/reject', [AdminPusatSuratController::class, 'rejectLetter'])->name('pengajuan.reject');
    
    // Notulensi Routes (AdminPusatNotulensiController)
    Route::get('/notulensi', [AdminPusatNotulensiController::class, 'meetingNotes'])->name('notulensi');
    Route::get('/notulensi/{meetingNote}', [AdminPusatNotulensiController::class, 'meetingNoteDetail'])->name('notulensi.detail');
    Route::post('/notulensi/{meetingNote}/follow-up', [AdminPusatNotulensiController::class, 'storeFollowUp'])->name('notulensi.follow-up.store');
    Route::post('/notulensi/{meetingNote}/approve', [AdminPusatNotulensiController::class, 'approveMeetingNote'])->name('notulensi.approve');
    Route::post('/notulensi/{meetingNote}/reject', [AdminPusatNotulensiController::class, 'rejectMeetingNote'])->name('notulensi.reject');

    // User Management Routes
    Route::get('/users', [AdminPusatController::class, 'users'])->name('users');
    Route::post('/users', [AdminPusatController::class, 'storeUser'])->name('users.store');
    Route::put('/users/{user}', [AdminPusatController::class, 'updateUser'])->name('users.update');
    Route::patch('/users/{user}/toggle-status', [AdminPusatController::class, 'toggleUserStatus'])->name('users.toggle-status');
    Route::delete('/users/{user}', [AdminPusatController::class, 'destroyUser'])->name('users.destroy');

    // Role Management Routes
    Route::get('/role', [AdminPusatController::class, 'roles'])->name('role');
    Route::post('/role', [AdminPusatController::class, 'storeRole'])->name('role.store');
    Route::put('/role/{role}', [AdminPusatController::class, 'updateRole'])->name('role.update');
    Route::delete('/role/{role}', [AdminPusatController::class, 'destroyRole'])->name('role.destroy');

    // Divisi Routes
    Route::get('/divisi', [AdminPusatController::class, 'divisions'])->name('divisi');
    Route::post('/divisi', [AdminPusatController::class, 'storeDivision'])->name('divisi.store');
    Route::put('/divisi/{division}', [AdminPusatController::class, 'updateDivision'])->name('divisi.update');
    Route::patch('/divisi/{division}/toggle-status', [AdminPusatController::class, 'toggleDivisionStatus'])->name('divisi.toggle-status');
    Route::delete('/divisi/{division}', [AdminPusatController::class, 'destroyDivision'])->name('divisi.destroy');

    // Kode Surat Routes
    Route::get('/kode-surat', [AdminPusatController::class, 'letterCodes'])->name('kode-surat');
    Route::post('/kode-surat', [AdminPusatController::class, 'storeLetterCode'])->name('kode-surat.store');
    Route::put('/kode-surat/{letterCode}', [AdminPusatController::class, 'updateLetterCode'])->name('kode-surat.update');
    Route::patch('/kode-surat/{letterCode}/toggle-status', [AdminPusatController::class, 'toggleLetterCodeStatus'])->name('kode-surat.toggle-status');
    Route::delete('/kode-surat/{letterCode}', [AdminPusatController::class, 'destroyLetterCode'])->name('kode-surat.destroy');

    // Semua Surat Routes (AdminPusatSuratController)
    Route::get('/surat', [AdminPusatSuratController::class, 'allLetters'])->name('semua-surat');
    Route::get('/surat/{letter}/preview', [AdminPusatSuratController::class, 'previewPDF'])->name('surat.preview');
    Route::get('/surat/{letter}/print', [AdminPusatSuratController::class, 'printLetter'])->name('surat.print');

    // Arsip Routes (AdminPusatSuratController)
    Route::get('/arsip', [AdminPusatSuratController::class, 'archives'])->name('arsip');

    // Settings Routes
    Route::get('/pengaturan', [AdminPusatController::class, 'settings'])->name('pengaturan');
    Route::post('/pengaturan', [AdminPusatController::class, 'updateSettings'])->name('pengaturan.update');
    Route::post('/pengaturan/password', [AdminPusatController::class, 'updatePassword'])->name('pengaturan.password');
});

// Atasan Divisi Routes
Route::middleware(['auth', 'active.user', 'role:atasan_divisi'])->prefix('atasan-divisi')->name('atasan-divisi.')->group(function () {
    Route::get('/dashboard', [AtasanDivisiController::class, 'dashboard'])->name('dashboard');
    
    // Pengajuan Surat Routes (AtasanDivisiSuratController)
    Route::get('/pengajuan', [AtasanDivisiSuratController::class, 'approvals'])->name('pengajuan');
    Route::get('/pengajuan/{letter}', [AtasanDivisiSuratController::class, 'approvalDetail'])->name('pengajuan.detail');
    Route::post('/pengajuan/{letter}/approve', [AtasanDivisiSuratController::class, 'approveLetter'])->name('pengajuan.approve');
    Route::post('/pengajuan/{letter}/reject', [AtasanDivisiSuratController::class, 'rejectLetter'])->name('pengajuan.reject');
    Route::get('/pengajuan/{letter}/preview', [AtasanDivisiSuratController::class, 'previewPDF'])->name('pengajuan.preview');
    
    // Notulensi Routes (AtasanDivisiNotulensiController)
    Route::get('/notulensi', [AtasanDivisiNotulensiController::class, 'meetingNotes'])->name('notulensi');
    Route::get('/notulensi/{meetingNote}', [AtasanDivisiNotulensiController::class, 'meetingNoteDetail'])->name('notulensi.detail');
    Route::post('/notulensi/{meetingNote}/follow-up', [AtasanDivisiNotulensiController::class, 'storeFollowUp'])->name('notulensi.follow-up.store');
    
    // Arsip Routes (AtasanDivisiSuratController)
    Route::get('/arsip', [AtasanDivisiSuratController::class, 'archives'])->name('arsip');
    
    // Tindak Lanjut Routes (AtasanDivisiNotulensiController)
    Route::get('/tindak-lanjut', [AtasanDivisiNotulensiController::class, 'followUps'])->name('tindak-lanjut');
    
    // Pengaturan Routes
    Route::get('/pengaturan', [AtasanDivisiController::class, 'settings'])->name('pengaturan');
    Route::post('/pengaturan', [AtasanDivisiController::class, 'updateSettings'])->name('pengaturan.update');
    Route::post('/pengaturan/password', [AtasanDivisiController::class, 'updatePassword'])->name('pengaturan.password');
});

// Admin Divisi Routes
Route::middleware(['auth', 'active.user', 'role:admin_divisi'])->prefix('admin-divisi')->name('admin-divisi.')->group(function () {
    Route::get('/dashboard', [AdminDivisiController::class, 'dashboard'])->name('dashboard');
    
    // Surat Routes (AdminDivisiSuratController)
    Route::get('/surat/buat', [AdminDivisiSuratController::class, 'createLetter'])->name('surat.create');
    Route::post('/surat', [AdminDivisiSuratController::class, 'storeLetter'])->name('surat.store');
    Route::post('/surat/preview-pdf', [AdminDivisiSuratController::class, 'previewLetterPDF'])->name('surat.preview-pdf');
    Route::get('/surat/masuk', [AdminDivisiSuratController::class, 'incomingLetters'])->name('surat.masuk');
    Route::get('/surat/keluar', [AdminDivisiSuratController::class, 'outgoingLetters'])->name('surat.keluar');
    Route::get('/surat/{letter}', [AdminDivisiSuratController::class, 'showLetter'])->name('surat.show');
    Route::get('/surat/{letter}/edit', [AdminDivisiSuratController::class, 'editLetter'])->name('surat.edit');
    Route::get('/surat/{letter}/preview', [AdminDivisiSuratController::class, 'previewPDF'])->name('surat.preview');
    Route::get('/surat/{letter}/print', [AdminDivisiSuratController::class, 'printLetter'])->name('surat.print');
    Route::put('/surat/{letter}', [AdminDivisiSuratController::class, 'updateLetter'])->name('surat.update');
    Route::delete('/surat/{letter}', [AdminDivisiSuratController::class, 'deleteLetter'])->name('surat.delete');
    
    // Notulensi Routes (AdminDivisiNotulensiController)
    Route::get('/notulensi/buat', [AdminDivisiNotulensiController::class, 'createMeetingNote'])->name('notulensi.create');
    Route::post('/notulensi', [AdminDivisiNotulensiController::class, 'storeMeetingNote'])->name('notulensi.store');
    Route::get('/notulensi', [AdminDivisiNotulensiController::class, 'meetingNotes'])->name('notulensi.index');
    Route::get('/notulensi/{meetingNote}', [AdminDivisiNotulensiController::class, 'showMeetingNote'])->name('notulensi.show');
    
    // Pengajuan Routes (AdminDivisiSuratController)
    Route::get('/pengajuan', [AdminDivisiSuratController::class, 'submissionLetters'])->name('pengajuan');
    Route::get('/pengajuan/{letter}/review', [AdminDivisiSuratController::class, 'reviewSubmission'])->name('pengajuan.review');
    Route::post('/pengajuan/{letter}/submit', [AdminDivisiSuratController::class, 'submitForApproval'])->name('pengajuan.submit');
    
    // Arsip Routes (AdminDivisiSuratController)
    Route::get('/arsip', [AdminDivisiSuratController::class, 'archives'])->name('arsip');
});
