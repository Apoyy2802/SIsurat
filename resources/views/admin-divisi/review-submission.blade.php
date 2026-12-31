@extends('layouts.app')

@section('title', 'Review Pengajuan Surat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/review-submission.css') }}">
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
        <a href="{{ route('admin-divisi.pengajuan') }}" class="nav-link active">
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
<div class="review-submission-container">
    <div class="page-header">
        <h1 class="page-title">Pengajuan Surat</h1>
        <nav class="breadcrumb">
            <a href="{{ route('admin-divisi.dashboard') }}" class="breadcrumb-link">Surat</a>
            <span class="breadcrumb-separator">></span>
            <a href="{{ route('admin-divisi.pengajuan') }}" class="breadcrumb-link">Pengajuan Surat</a>
        </nav>
    </div>

    <!-- Stepper -->
    <div class="stepper-wrapper">
        <div class="stepper-item completed">
            <div class="stepper-circle">1</div>
            <div class="stepper-label">Draft Surat</div>
        </div>
        <div class="stepper-line completed"></div>
        <div class="stepper-item active">
            <div class="stepper-circle">2</div>
            <div class="stepper-label">Review</div>
        </div>
        <div class="stepper-line"></div>
        <div class="stepper-item">
            <div class="stepper-circle">3</div>
            <div class="stepper-label">Kirim Pengajuan</div>
        </div>
    </div>

    <!-- Review Card -->
    <div class="review-card">
        <div class="review-header">
            <h2 class="review-title">Review Surat</h2>
        </div>

        <div class="review-body">
            <div class="review-grid">
                <!-- Jenis Surat -->
                <div class="review-item">
                    <label class="review-label">Jenis Surat</label>
                    <div class="review-value">{{ $letter->letterCode->name }}</div>
                </div>

                <!-- Perihal -->
                <div class="review-item">
                    <label class="review-label">Perihal</label>
                    <div class="review-value">{{ $letter->subject }}</div>
                </div>

                <!-- Tujuan -->
                <div class="review-item">
                    <label class="review-label">Tujuan</label>
                    <div class="review-value">{{ $letter->recipient ?? 'Admin Pusat' }}</div>
                </div>

                <!-- Tanggal Surat -->
                <div class="review-item">
                    <label class="review-label">Tanggal Surat</label>
                    <div class="review-value">{{ \Carbon\Carbon::parse($letter->letter_date)->format('d M Y') }}</div>
                </div>

                <!-- Lampiran -->
                @if($letter->attachment)
                <div class="review-item full-width">
                    <label class="review-label">Lampiran</label>
                    <div class="review-value">
                        <a href="{{ Storage::url($letter->attachment) }}" target="_blank" class="attachment-link">
                            <i class="bi bi-paperclip"></i>
                            {{ basename($letter->attachment) }}
                            <i class="bi bi-box-arrow-up-right"></i>
                        </a>
                    </div>
                </div>
                @endif
            </div>

            <!-- Isi Surat -->
            <div class="content-section">
                <label class="content-label">Isi Surat</label>
                <div class="content-box">
                    <div class="content-text">
                        {{ $letter->content_plain }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="review-actions">
            <a href="{{ route('admin-divisi.pengajuan') }}" class="btn btn-cancel">
                <i class="bi bi-arrow-left"></i>
                Kembali
            </a>
            <form action="{{ route('admin-divisi.pengajuan.submit', $letter->id) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-submit">
                    <i class="bi bi-send"></i>
                    Kirim Pengajuan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
