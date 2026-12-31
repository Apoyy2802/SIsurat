@extends('layouts.app')

@section('title', 'Detail Notulensi')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/show-letter.css') }}">
<style>
    .attendees-list {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-top: 4px;
    }
    .attendee-tag {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        color: #15803d;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
    }
    .time-range {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }
    .time-range i {
        color: #6b7280;
    }
    .follow-up-card {
        background: #f9fafb;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 16px;
        margin-bottom: 12px;
    }
    .follow-up-card:last-child {
        margin-bottom: 0;
    }
    .follow-up-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 8px;
    }
    .follow-up-task {
        font-weight: 600;
        font-size: 14px;
        color: #111827;
    }
    .follow-up-meta {
        font-size: 12px;
        color: #6b7280;
        margin-top: 4px;
    }
    .follow-up-status {
        font-size: 12px;
        font-weight: 500;
        padding: 3px 10px;
        border-radius: 20px;
    }
    .status-pending  { background: #fef9c3; color: #854d0e; }
    .status-progress { background: #dbeafe; color: #1d4ed8; }
    .status-done     { background: #dcfce7; color: #15803d; }
    .empty-follow-up {
        text-align: center;
        padding: 30px 0;
        color: #9ca3af;
        font-size: 14px;
    }
    .empty-follow-up i {
        font-size: 32px;
        display: block;
        margin-bottom: 8px;
    }
</style>
@endsection

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('admin-divisi.dashboard') }}" class="nav-link {{ Request::routeIs('admin-divisi.dashboard') ? 'active' : '' }}">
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
<div class="show-letter-container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Detail Notulensi</h1>
            <nav class="breadcrumb">
                <a href="{{ route('admin-divisi.dashboard') }}" class="breadcrumb-link">Notulensi</a>
                <span class="breadcrumb-separator">></span>
                <a href="{{ route('admin-divisi.notulensi.index') }}" class="breadcrumb-link">Daftar Notulensi</a>
                <span class="breadcrumb-separator">></span>
                <span class="breadcrumb-current">{{ $meetingNote->meeting_number }}</span>
            </nav>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin-divisi.notulensi.index') }}" class="btn btn-back">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
            @if($meetingNote->attachment)
            <a href="{{ Storage::url($meetingNote->attachment) }}" class="btn btn-download" target="_blank">
                <i class="bi bi-download"></i>
                Download Lampiran
            </a>
            @endif
        </div>
    </div>

    <div class="letter-content">

        {{-- ---- INFORMASI RAPAT ---- --}}
        <div class="info-card">
            <div class="info-header">
                <div class="info-title-wrapper">
                    <h2 class="info-title">Informasi Rapat</h2>
                </div>
            </div>

            <div class="info-grid">
                <div class="info-item">
                    <label class="info-label">Nomor Notulensi</label>
                    <div class="info-value">{{ $meetingNote->meeting_number }}</div>
                </div>

                <div class="info-item">
                    <label class="info-label">Judul Rapat</label>
                    <div class="info-value">{{ $meetingNote->title }}</div>
                </div>

                <div class="info-item">
                    <label class="info-label">Tanggal Rapat</label>
                    <div class="info-value">
                        <i class="bi bi-calendar3"></i>
                        {{ \Carbon\Carbon::parse($meetingNote->meeting_date)->format('d F Y') }}
                    </div>
                </div>

                <div class="info-item">
                    <label class="info-label">Waktu Rapat</label>
                    <div class="info-value">
                        <div class="time-range">
                            <i class="bi bi-clock"></i>
                            {{ \Carbon\Carbon::parse($meetingNote->start_time)->format('H:i') }}
                            &ndash;
                            {{ \Carbon\Carbon::parse($meetingNote->end_time)->format('H:i') }} WIB
                        </div>
                    </div>
                </div>

                <div class="info-item">
                    <label class="info-label">Lokasi</label>
                    <div class="info-value">
                        <i class="bi bi-geo-alt"></i>
                        {{ $meetingNote->location ?? '-' }}
                    </div>
                </div>

                <div class="info-item">
                    <label class="info-label">Divisi</label>
                    <div class="info-value">{{ $meetingNote->division->name }}</div>
                </div>

                <div class="info-item full-width">
                    <label class="info-label">Dibuat Oleh</label>
                    <div class="info-value">
                        <div class="creator-info">
                            <div class="creator-avatar">
                                {{ strtoupper(substr($meetingNote->creator->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="creator-name">{{ $meetingNote->creator->name }}</div>
                                <div class="creator-role">{{ $meetingNote->division->name }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Peserta --}}
                @php
                    $attendees = is_array($meetingNote->attendees)
                        ? $meetingNote->attendees
                        : json_decode($meetingNote->attendees, true) ?? [];
                @endphp
                @if(count($attendees) > 0)
                <div class="info-item full-width">
                    <label class="info-label">Peserta Rapat ({{ count($attendees) }} orang)</label>
                    <div class="info-value">
                        <div class="attendees-list">
                            @foreach($attendees as $attendee)
                                <span class="attendee-tag">{{ $attendee }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endif

                @if($meetingNote->attachment)
                <div class="info-item full-width">
                    <label class="info-label">Lampiran</label>
                    <div class="info-value">
                        <a href="{{ Storage::url($meetingNote->attachment) }}" class="attachment-link" target="_blank">
                            <i class="bi bi-paperclip"></i>
                            {{ basename($meetingNote->attachment) }}
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>

        {{-- ---- AGENDA ---- --}}
        <div class="content-card">
            <div class="content-header">
                <h2 class="content-title">
                    <i class="bi bi-list-task"></i>
                    Agenda Rapat
                </h2>
            </div>
            <div class="content-body">
                <div class="letter-text">{{ $meetingNote->agenda ?? '-' }}</div>
            </div>
        </div>

        {{-- ---- HASIL DISKUSI ---- --}}
        <div class="content-card">
            <div class="content-header">
                <h2 class="content-title">
                    <i class="bi bi-chat-square-text"></i>
                    Hasil Diskusi
                </h2>
            </div>
            <div class="content-body">
                <div class="letter-text">{{ $meetingNote->discussion ?? '-' }}</div>
            </div>
        </div>

        {{-- ---- KEPUTUSAN ---- --}}
        <div class="content-card">
            <div class="content-header">
                <h2 class="content-title">
                    <i class="bi bi-check2-square"></i>
                    Keputusan Rapat
                </h2>
            </div>
            <div class="content-body">
                <div class="letter-text">{{ $meetingNote->decisions ?? '-' }}</div>
            </div>
        </div>

        {{-- ---- CATATAN (opsional) ---- --}}
        @if($meetingNote->notes)
        <div class="content-card">
            <div class="content-header">
                <h2 class="content-title">
                    <i class="bi bi-sticky"></i>
                    Catatan Tambahan
                </h2>
            </div>
            <div class="content-body">
                <div class="notes-text">
                    <i class="bi bi-sticky"></i>
                    {{ $meetingNote->notes }}
                </div>
            </div>
        </div>
        @endif

        {{-- ---- TINDAK LANJUT ---- --}}
        <div class="content-card">
            <div class="content-header">
                <h2 class="content-title">
                    <i class="bi bi-arrow-right-circle"></i>
                    Tindak Lanjut
                </h2>
            </div>
            <div class="content-body">
                @if($meetingNote->followUps->count() > 0)
                    @foreach($meetingNote->followUps as $followUp)
                    <div class="follow-up-card">
                        <div class="follow-up-header">
                            <div class="follow-up-task">{{ $followUp->task }}</div>
                            @php
                                $statusLabel = match($followUp->status ?? 'pending') {
                                    'in_progress' => ['label' => 'Sedang Berjalan', 'class' => 'status-progress'],
                                    'completed'   => ['label' => 'Selesai',         'class' => 'status-done'],
                                    default       => ['label' => 'Belum Dimulai',   'class' => 'status-pending'],
                                };
                            @endphp
                            <span class="follow-up-status {{ $statusLabel['class'] }}">
                                {{ $statusLabel['label'] }}
                            </span>
                        </div>
                        <div class="follow-up-meta">
                            @if($followUp->assigned_to)
                                <i class="bi bi-person"></i> {{ $followUp->assigned_to }}
                            @endif
                            @if($followUp->due_date)
                                &nbsp;&bull;&nbsp; <i class="bi bi-calendar"></i>
                                Tenggat: {{ \Carbon\Carbon::parse($followUp->due_date)->format('d M Y') }}
                            @endif
                            @if($followUp->description)
                                <div style="margin-top:6px; color:#374151;">{{ $followUp->description }}</div>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="empty-follow-up">
                        <i class="bi bi-clipboard-check"></i>
                        Belum ada tindak lanjut untuk notulensi ini.
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
@endsection
