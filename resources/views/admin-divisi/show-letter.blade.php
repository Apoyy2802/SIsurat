@extends('layouts.app')

@section('title', 'Detail Surat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/show-letter.css') }}">
@endsection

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
        <a href="{{ route('admin-divisi.notulensi.create') }}" class="nav-link">
            <i class="bi bi-journal-plus"></i>
            Buat Notulensi
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.notulensi.index') }}" class="nav-link">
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
<div class="show-letter-container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Surat</h1>
            <nav class="breadcrumb">
                <a href="{{ route('admin-divisi.dashboard') }}" class="breadcrumb-link">Surat</a>
                <span class="breadcrumb-separator">></span>
                <a href="{{ route('admin-divisi.surat.masuk') }}" class="breadcrumb-link">Surat Masuk</a>
                <span class="breadcrumb-separator">></span>
                <span class="breadcrumb-current">{{ $letter->letter_number }}</span>
            </nav>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin-divisi.surat.masuk') }}" class="btn btn-back">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
            @if($letter->attachment)
            <a href="{{ route('admin-divisi.surat.preview', $letter->id) }}" class="btn btn-preview" target="_blank">
                <i class="bi bi-eye"></i>
                Preview PDF
            </a>
            <a href="{{ Storage::url($letter->attachment) }}" class="btn btn-download" target="_blank">
                <i class="bi bi-download"></i>
                Download Lampiran
            </a>
            @endif
        </div>
    </div>

    <div class="letter-content">
        <!-- Letter Info Card -->
        <div class="info-card">
            <div class="info-header">
                <div class="info-title-wrapper">
                    <h2 class="info-title">Informasi Surat</h2>
                    @if($letter->status == 'draft')
                        <span class="status-badge status-draft">
                            <i class="bi bi-circle-fill"></i>
                            Draft
                        </span>
                    @elseif($letter->status == 'pending')
                        <span class="status-badge status-pending">
                            <i class="bi bi-circle-fill"></i>
                            Menunggu
                        </span>
                    @elseif($letter->status == 'approved')
                        <span class="status-badge status-approved">
                            <i class="bi bi-check-circle-fill"></i>
                            Disetujui
                        </span>
                    @elseif($letter->status == 'rejected')
                        <span class="status-badge status-rejected">
                            <i class="bi bi-x-circle-fill"></i>
                            Ditolak
                        </span>
                    @elseif($letter->status == 'archived')
                        <span class="status-badge status-archived">
                            <i class="bi bi-archive-fill"></i>
                            Diarsipkan
                        </span>
                    @endif
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <label class="info-label">Nomor Surat</label>
                    <div class="info-value">{{ $letter->letter_number }}</div>
                </div>

                <div class="info-item">
                    <label class="info-label">Jenis Surat</label>
                    <div class="info-value">
                        {{ $letter->letterCode->name }}
                        <span class="info-badge">{{ strtoupper($letter->type) }}</span>
                    </div>
                </div>

                <div class="info-item">
                    <label class="info-label">Tanggal Surat</label>
                    <div class="info-value">
                        <i class="bi bi-calendar3"></i>
                        {{ \Carbon\Carbon::parse($letter->letter_date)->format('d F Y') }}
                    </div>
                </div>

                <div class="info-item">
                    <label class="info-label">Divisi</label>
                    <div class="info-value">{{ $letter->division->name }}</div>
                </div>

                <div class="info-item">
                    <label class="info-label">Pengirim</label>
                    <div class="info-value">{{ $letter->sender ?? 'N/A' }}</div>
                </div>

                <div class="info-item">
                    <label class="info-label">Penerima</label>
                    <div class="info-value">{{ $letter->recipient ?? 'N/A' }}</div>
                </div>

                <div class="info-item full-width">
                    <label class="info-label">Dibuat Oleh</label>
                    <div class="info-value">
                        <div class="creator-info">
                            <div class="creator-avatar">
                                {{ strtoupper(substr($letter->creator->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="creator-name">{{ $letter->creator->name }}</div>
                                <div class="creator-role">{{ $letter->creator->role->display_name }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                @if($letter->attachment)
                <div class="info-item full-width">
                    <label class="info-label">Lampiran</label>
                    <div class="info-value">
                        <a href="{{ Storage::url($letter->attachment) }}" class="attachment-link" target="_blank">
                            <i class="bi bi-paperclip"></i>
                            {{ basename($letter->attachment) }}
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Letter Subject & Content -->
        <div class="content-card">
            <div class="content-header">
                <h2 class="content-title">Perihal</h2>
            </div>
            <div class="content-body">
                <p class="subject-text">{{ $letter->subject }}</p>
            </div>
        </div>

        <div class="content-card">
            <div class="content-header">
                <h2 class="content-title">Isi Surat</h2>
            </div>
            <div class="content-body">
                <div class="letter-text">
                    {{ $letter->content_plain }}
                </div>
            </div>
        </div>

        <!-- Approval History (if exists) -->
        @if($letter->approvals->count() > 0)
        <div class="content-card">
            <div class="content-header">
                <h2 class="content-title">Riwayat Persetujuan</h2>
            </div>
            <div class="content-body">
                <div class="timeline">
                    @foreach($letter->approvals as $approval)
                    <div class="timeline-item">
                        <div class="timeline-marker {{ $approval->status }}"></div>
                        <div class="timeline-content">
                            <div class="timeline-header">
                                <div class="approver-info">
                                    <div class="approver-avatar">
                                        {{ strtoupper(substr($approval->user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="approver-name">{{ $approval->user->name }}</div>
                                        <div class="approver-role">{{ $approval->user->role->display_name }}</div>
                                    </div>
                                </div>
                                <div class="timeline-status">
                                    @if($approval->status == 'approved')
                                        <span class="status-badge status-approved">
                                            <i class="bi bi-check-circle-fill"></i>
                                            Disetujui
                                        </span>
                                    @elseif($approval->status == 'rejected')
                                        <span class="status-badge status-rejected">
                                            <i class="bi bi-x-circle-fill"></i>
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="status-badge status-pending">
                                            <i class="bi bi-clock"></i>
                                            Menunggu
                                        </span>
                                    @endif
                                </div>
                            </div>
                            @if($approval->notes)
                            <div class="timeline-notes">
                                <i class="bi bi-chat-left-text"></i>
                                {{ $approval->notes }}
                            </div>
                            @endif
                            <div class="timeline-date">
                                {{ $approval->updated_at->format('d F Y, H:i') }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

        <!-- QR Code (if approved and QR exists) -->
        @if($letter->status == 'approved' && $letter->qr_code)
        <div class="content-card">
            <div class="content-header">
                <h2 class="content-title">
                    <i class="bi bi-qr-code"></i>
                    QR Code Surat
                </h2>
            </div>
            <div class="content-body">
                <div class="qr-code-section">
                    <div class="qr-code-wrapper">
                        <img src="{{ Storage::url($letter->qr_code) }}" alt="QR Code {{ $letter->letter_number }}" class="qr-code-image">
                    </div>
                    <div class="qr-code-info">
                        <div class="qr-info-item">
                            <i class="bi bi-info-circle-fill"></i>
                            <span>Scan QR Code ini untuk verifikasi keaslian surat</span>
                        </div>
                        <div class="qr-info-item">
                            <i class="bi bi-shield-check"></i>
                            <span>QR Code dibuat otomatis saat surat disetujui</span>
                        </div>
                        <a href="{{ Storage::url($letter->qr_code) }}" class="btn btn-download-qr" download>
                            <i class="bi bi-download"></i>
                            Download QR Code
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <!-- Notes (if exists) -->
        @if($letter->notes)
        <div class="content-card">
            <div class="content-header">
                <h2 class="content-title">Catatan</h2>
            </div>
            <div class="content-body">
                <div class="notes-text">
                    <i class="bi bi-sticky"></i>
                    {{ $letter->notes }}
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
