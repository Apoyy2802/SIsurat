@extends('layouts.app')

@section('title', 'Pengajuan Surat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/submission-letters.css') }}">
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
<div class="submission-letters-container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Pengajuan Surat</h1>
            <nav class="breadcrumb">
                <a href="{{ route('admin-divisi.dashboard') }}" class="breadcrumb-link">Surat</a>
                <span class="breadcrumb-separator">></span>
                <span class="breadcrumb-current">Pengajuan Surat</span>
            </nav>
        </div>
    </div>

    <!-- Draft Letters List -->
    <div class="letters-card">
        <div class="letters-header">
            <div class="letters-info">
                <h2 class="letters-title">Daftar Draft Surat</h2>
                <p class="letters-count">{{ $draftLetters->total() }} draft surat siap diajukan</p>
            </div>
        </div>

        @if($draftLetters->count() > 0)
        <div class="table-responsive">
            <table class="letters-table">
                <thead>
                    <tr>
                        <th>Nomor Surat</th>
                        <th>Jenis Surat</th>
                        <th>Perihal</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($draftLetters as $letter)
                    <tr>
                        <td>
                            <div class="letter-number">
                                <i class="bi bi-file-earmark-text"></i>
                                <span>{{ $letter->letter_number }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="letter-type">
                                <strong>{{ $letter->letterCode->name }}</strong>
                                <small>{{ $letter->letterCode->code }}</small>
                            </div>
                        </td>
                        <td>
                            <div class="subject-text">
                                {{ \Str::limit($letter->subject, 60) }}
                            </div>
                        </td>
                        <td>
                            <div class="date-info">
                                {{ \Carbon\Carbon::parse($letter->letter_date)->format('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin-divisi.pengajuan.review', $letter->id) }}" class="btn-submit">
                                    <i class="bi bi-send"></i>
                                    Ajukan
                                </a>
                                <a href="{{ route('admin-divisi.surat.edit', $letter->id) }}" class="btn-edit">
                                    <i class="bi bi-pencil"></i>
                                    Edit
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($draftLetters->hasPages())
        <div class="pagination-wrapper">
            {{ $draftLetters->links() }}
        </div>
        @endif

        @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-file-earmark-check"></i>
            </div>
            <h3 class="empty-title">Tidak ada draft surat</h3>
            <p class="empty-text">Belum ada surat draft yang dapat diajukan. Buat surat baru terlebih dahulu.</p>
            <a href="{{ route('admin-divisi.surat.create') }}" class="btn btn-create">
                <i class="bi bi-plus-circle"></i>
                Buat Surat Baru
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
