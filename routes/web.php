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
use Illuminate\Support\Facades\Route;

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
Route::get('/letter/verify/{letter}', function(\App\Models\Letter $letter) {
    return view('public.letter-verify', compact('letter'));
})->name('letter.verify');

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
