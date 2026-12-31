@extends('layouts.app')

@section('title', 'Dashboard Admin Divisi')

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('admin-divisi.dashboard') }}" class="nav-link {{ Request::routeIs('admin-divisi.dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.create') }}" class="nav-link {{ Request::routeIs('admin-divisi.surat.create') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-plus"></i>
            Buat Surat
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.masuk') }}" class="nav-link {{ Request::routeIs('admin-divisi.surat.masuk') ? 'active' : '' }}">
            <i class="bi bi-inbox"></i>
            Surat Masuk
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.keluar') }}" class="nav-link {{ Request::routeIs('admin-divisi.surat.keluar') ? 'active' : '' }}">
            <i class="bi bi-send"></i>
            Surat Keluar
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.pengajuan') }}" class="nav-link {{ Request::routeIs('admin-divisi.pengajuan*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-check"></i>
            Pengajuan Surat
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.notulensi.create') }}" class="nav-link {{ Request::routeIs('admin-divisi.notulensi.create') ? 'active' : '' }}">
            <i class="bi bi-journal-plus"></i>
            Buat Notulensi
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.notulensi.index') }}" class="nav-link {{ Request::routeIs('admin-divisi.notulensi.index') || Request::routeIs('admin-divisi.notulensi.show') ? 'active' : '' }}">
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

@section('breadcrumb')
    Dashboard
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard Admin Divisi - {{ auth()->user()->division->name }}</h1>
    <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}</p>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #6b7280;">
            <div class="stats-icon" style="background: #f3f4f6; color: #6b7280;">
                <i class="bi bi-file-earmark"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Surat Dibuat (Draft)</div>
                <div class="stats-value">{{ $totalDrafts }}</div>
                <div class="stats-subtext">Draft</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #f59e0b;">
            <div class="stats-icon" style="background: #fef3c7; color: #f59e0b;">
                <i class="bi bi-send"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Pengajuan Surat</div>
                <div class="stats-value">{{ $totalSubmitted }}</div>
                <div class="stats-subtext">Menunggu approval</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #10b981;">
            <div class="stats-icon" style="background: #d1fae5; color: #10b981;">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Surat Disetujui</div>
                <div class="stats-value">{{ $totalApproved }}</div>
                <div class="stats-subtext">Bulan ini</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #ef4444;">
            <div class="stats-icon" style="background: #fee2e2; color: #ef4444;">
                <i class="bi bi-x-circle-fill"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Surat Ditolak</div>
                <div class="stats-value">{{ $totalRejected }}</div>
                <div class="stats-subtext">Perlu revisi</div>
            </div>
        </div>
    </div>
</div>

<!-- Aktivitas Surat Divisi -->
<div class="card-custom">
    <div class="card-header-custom">
        <h5 class="card-title">Aktivitas Surat Divisi</h5>
        <a href="#" class="link-primary">Lihat Semua</a>
    </div>
    <div class="card-body-custom">
        @if($recentLetters->count() > 0)
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Nomor Surat</th>
                    <th>Perihal</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentLetters as $letter)
                <tr>
                    <td><strong>{{ $letter->letter_number }}</strong></td>
                    <td>{{ \Str::limit($letter->subject, 50) }}</td>
                    <td>{{ $letter->letter_date->format('d/m/y') }}</td>
                    <td>
                        @if($letter->status == 'draft')
                            <span class="badge-status badge-draft">Draft</span>
                        @elseif($letter->status == 'submitted')
                            <span class="badge-status badge-submitted">Menunggu</span>
                        @elseif($letter->status == 'approved')
                            <span class="badge-status badge-approved">Disetujui</span>
                        @elseif($letter->status == 'rejected')
                            <span class="badge-status badge-rejected">Ditolak</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>Belum ada surat</p>
        </div>
        @endif
    </div>
</div>

<!-- Two Column Layout -->
<div class="row g-4 mt-0">
    <!-- Notulensi Terbaru -->
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="card-title">Notulensi Terbaru</h5>
                <a href="#" class="link-primary">Lihat Semua Notulensi</a>
            </div>
            <div class="card-body-custom">
                @if($recentMeetings->count() > 0)
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentMeetings as $meeting)
                        <tr>
                            <td>{{ \Str::limit($meeting->title, 40) }}</td>
                            <td>{{ $meeting->meeting_date->format('d/m/y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="empty-state">
                    <i class="bi bi-journal-text"></i>
                    <p>Belum ada notulen</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tindak Lanjut Saya -->
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="card-title">Tindak Lanjut Saya</h5>
                <a href="#" class="link-primary">Lihat Semua Tindak Lanjut</a>
            </div>
            <div class="card-body-custom">
                @if($followUps->count() > 0)
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Tugas</th>
                            <th>Deadline</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($followUps as $followUp)
                        <tr>
                            <td>{{ \Str::limit($followUp->task, 40) }}</td>
                            <td>{{ $followUp->due_date->format('d/m/y') }}</td>
                            <td>
                                @if($followUp->status == 'pending')
                                    <span class="badge-status badge-submitted">Pending</span>
                                @elseif($followUp->status == 'in_progress')
                                    <span class="badge-status badge-draft">Progress</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div class="empty-state">
                    <i class="bi bi-list-check"></i>
                    <p>Tidak ada tindak lanjut</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
