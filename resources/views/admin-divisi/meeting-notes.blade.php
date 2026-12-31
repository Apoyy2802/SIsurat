@extends('layouts.app')

@section('title', 'Daftar Notulensi')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/meeting-notes.css') }}">
@endsection

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('admin-divisi.dashboard') }}" class="nav-link">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.create') }}" class="nav-link">
            <i class="bi bi-file-earmark-plus"></i>
            Buat Surat
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.masuk') }}" class="nav-link">
            <i class="bi bi-inbox"></i>
            Surat Masuk
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.keluar') }}" class="nav-link">
            <i class="bi bi-send"></i>
            Surat Keluar
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.pengajuan') }}" class="nav-link">
            <i class="bi bi-file-earmark-check"></i>
            Pengajuan Surat
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.notulensi.create') }}" class="nav-link">
            <i class="bi bi-journal-plus"></i>
            Buat Notulensi
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.notulensi.index') }}" class="nav-link active">
            <i class="bi bi-journal-text"></i>
            Daftar Notulensi
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.arsip') }}" class="nav-link {{ Request::routeIs('admin-divisi.arsip') ? 'active' : '' }}">
            <i class="bi bi-archive"></i>
            Arsip
        </a>
    </div>
@endsection

@section('content')
<div class="meeting-notes-container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar Notulensi</h1>
            <nav class="breadcrumb">
                <a href="{{ route('admin-divisi.dashboard') }}" class="breadcrumb-link">Notulensi</a>
                <span class="breadcrumb-separator">></span>
                <span class="breadcrumb-current">Daftar Notulensi</span>
            </nav>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin-divisi.notulensi.create') }}" class="btn btn-create">
                <i class="bi bi-plus-circle"></i>
                Buat Notulensi Baru
            </a>
        </div>
    </div>

    <!-- Filter & Search Section -->
    <div class="filter-card">
        <form method="GET" action="{{ route('admin-divisi.notulensi.index') }}" class="filter-form">
            <div class="filter-grid">
                <!-- Search -->
                <div class="filter-group">
                    <label for="search" class="filter-label">
                        <i class="bi bi-search"></i>
                        Cari Notulensi
                    </label>
                    <input 
                        type="text" 
                        name="search" 
                        id="search" 
                        class="filter-input"
                        placeholder="Nomor notulensi, judul rapat..."
                        value="{{ request('search') }}"
                    >
                </div>

                <!-- Date From -->
                <div class="filter-group">
                    <label for="date_from" class="filter-label">
                        <i class="bi bi-calendar"></i>
                        Dari Tanggal
                    </label>
                    <input 
                        type="date" 
                        name="date_from" 
                        id="date_from" 
                        class="filter-input"
                        value="{{ request('date_from') }}"
                    >
                </div>

                <!-- Date To -->
                <div class="filter-group">
                    <label for="date_to" class="filter-label">
                        <i class="bi bi-calendar"></i>
                        Sampai Tanggal
                    </label>
                    <input 
                        type="date" 
                        name="date_to" 
                        id="date_to" 
                        class="filter-input"
                        value="{{ request('date_to') }}"
                    >
                </div>
            </div>

            <div class="filter-actions">
                <a href="{{ route('admin-divisi.notulensi.index') }}" class="btn btn-reset">
                    <i class="bi bi-x-circle"></i>
                    Reset Filter
                </a>
                <button type="submit" class="btn btn-filter">
                    <i class="bi bi-search"></i>
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <!-- Meeting Notes List -->
    <div class="notes-card">
        <div class="notes-header">
            <div class="notes-info">
                <h2 class="notes-title">Daftar Notulensi Rapat</h2>
                <p class="notes-count">{{ $meetingNotes->total() }} notulensi ditemukan</p>
            </div>
        </div>

        @if($meetingNotes->count() > 0)
        <div class="table-responsive">
            <table class="notes-table">
                <thead>
                    <tr>
                        <th>Nomor Notulensi</th>
                        <th>Judul Rapat</th>
                        <th>Tanggal Rapat</th>
                        <th>Dibuat Oleh</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($meetingNotes as $note)
                    <tr>
                        <td>
                            <div class="note-number">
                                <i class="bi bi-journal-text"></i>
                                <span>{{ $note->meeting_number }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="note-title">
                                {{ \Str::limit($note->title, 60) }}
                            </div>
                        </td>
                        <td>
                            <div class="date-info">
                                {{ \Carbon\Carbon::parse($note->meeting_date)->format('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="creator-info">
                                <strong>{{ $note->creator->name }}</strong>
                                <small>{{ $note->division->name }}</small>
                            </div>
                        </td>
                        <td>
                            @if(($note->status ?? 'pending') === 'approved')
                                <span class="status-badge status-approved">
                                    <i class="bi bi-check-circle-fill"></i>
                                    Disetujui
                                </span>
                            @elseif(($note->status ?? 'pending') === 'rejected')
                                <span class="status-badge status-rejected">
                                    <i class="bi bi-x-circle-fill"></i>
                                    Ditolak
                                </span>
                            @else
                                <span class="status-badge status-pending">
                                    <i class="bi bi-circle-fill"></i>
                                    Menunggu
                                </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin-divisi.notulensi.show', $note->id) }}" class="btn-action btn-view" title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($meetingNotes->hasPages())
        <div class="pagination-wrapper">
            {{ $meetingNotes->links() }}
        </div>
        @endif

        @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-journal-text"></i>
            </div>
            <h3 class="empty-title">Tidak ada notulensi</h3>
            <p class="empty-text">Belum ada notulensi rapat yang ditemukan dengan filter yang dipilih.</p>
            <div class="empty-actions">
                <a href="{{ route('admin-divisi.notulensi.index') }}" class="btn btn-reset">
                    <i class="bi bi-arrow-clockwise"></i>
                    Reset Filter
                </a>
                <a href="{{ route('admin-divisi.notulensi.create') }}" class="btn btn-create">
                    <i class="bi bi-plus-circle"></i>
                    Buat Notulensi Baru
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
