@extends('layouts.app')

@section('title', 'Arsip Surat - Admin Pusat')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/admin-pusat-arsip.css') }}">
@endsection

@section('sidebar')
    @include('partials.sidebar-admin-pusat')
@endsection

@section('content')
<div class="ar-archives-container">

    <div class="ar-page-header">
        <div>
            <h1 class="ar-page-title">Arsip Surat</h1>
            <nav class="ar-breadcrumb">
                <a href="{{ route('admin-pusat.dashboard') }}" class="ar-breadcrumb-link">Dashboard</a>
                <span class="ar-breadcrumb-separator">></span>
                <span class="ar-breadcrumb-current">Arsip</span>
            </nav>
        </div>
    </div>

    {{-- Filter: cari, jenis, rentang tanggal (mirip Atasan Divisi) --}}
    <div class="ar-filter-card">
        <form method="GET" action="{{ route('admin-pusat.arsip') }}" class="ar-filter-form">
            <div class="ar-filter-grid">
                <div class="ar-filter-group">
                    <label for="search" class="ar-filter-label">
                        <i class="bi bi-search"></i>
                        Cari Surat
                    </label>
                    <input type="text" name="search" id="search" class="ar-filter-input" placeholder="Nomor surat, perihal..." value="{{ request('search') }}">
                </div>

                <div class="ar-filter-group">
                    <label for="type" class="ar-filter-label">
                        <i class="bi bi-funnel"></i>
                        Jenis Surat
                    </label>
                    <select name="type" id="type" class="ar-filter-select">
                        <option value="">Semua Jenis</option>
                        <option value="incoming" {{ request('type') == 'incoming' ? 'selected' : '' }}>Surat Masuk</option>
                        <option value="outgoing" {{ request('type') == 'outgoing' ? 'selected' : '' }}>Surat Keluar</option>
                    </select>
                </div>

                <div class="ar-filter-group">
                    <label for="date_from" class="ar-filter-label">
                        <i class="bi bi-calendar"></i>
                        Dari Tanggal
                    </label>
                    <input type="date" name="date_from" id="date_from" class="ar-filter-input" value="{{ request('date_from') }}">
                </div>

                <div class="ar-filter-group">
                    <label for="date_to" class="ar-filter-label">
                        <i class="bi bi-calendar"></i>
                        Sampai Tanggal
                    </label>
                    <input type="date" name="date_to" id="date_to" class="ar-filter-input" value="{{ request('date_to') }}">
                </div>
            </div>

            <div class="ar-filter-actions">
                <a href="{{ route('admin-pusat.arsip') }}" class="ar-btn ar-btn-reset">
                    <i class="bi bi-x-circle"></i>
                    Reset Filter
                </a>
                <button type="submit" class="ar-btn ar-btn-filter">
                    <i class="bi bi-search"></i>
                    Terapkan Filter
                </button>
            </div>
        </form>
    </div>

    <div class="ar-archives-card">
        <div class="ar-archives-header">
            <div class="ar-archives-info">
                <h2 class="ar-archives-title">Daftar Arsip Surat</h2>
                <p class="ar-archives-count">{{ $archives->total() }} surat diarsipkan</p>
            </div>
        </div>

        @if($archives->count() > 0)
            <div class="ar-table-responsive">
                <table class="ar-archives-table">
                    <thead>
                        <tr>
                            <th>Nomor Surat</th>
                            <th>Divisi</th>
                            <th>Jenis</th>
                            <th>Perihal</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($archives as $letter)
                            <tr>
                                <td>
                                    <div class="ar-letter-number">
                                        <i class="bi bi-file-earmark-text"></i>
                                        <span>{{ $letter->letter_number }}</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="ar-division-text">{{ $letter->division->name ?? '-' }}</span>
                                </td>
                                <td>
                                    @if($letter->type == 'incoming')
                                        <span class="ar-type-badge ar-type-incoming">
                                            <i class="bi bi-inbox"></i>
                                            Masuk
                                        </span>
                                    @else
                                        <span class="ar-type-badge ar-type-outgoing">
                                            <i class="bi bi-send"></i>
                                            Keluar
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="ar-subject-text">
                                        {{ \Str::limit($letter->subject, 60) }}
                                    </div>
                                </td>
                                <td>
                                    <div class="ar-date-info">
                                        {{ $letter->letter_date->format('d M Y') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="ar-action-buttons">
                                        <a href="{{ route('admin-pusat.pengajuan.detail', ['letter' => $letter->id]) }}" class="ar-btn-action ar-btn-view" title="Lihat Detail">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        @if($letter->attachment)
                                            <a href="{{ Storage::url($letter->attachment) }}" class="ar-btn-action ar-btn-download" title="Download Lampiran" target="_blank">
                                                <i class="bi bi-download"></i>
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($archives->hasPages())
                <div class="ar-pagination-wrapper">
                    {{ $archives->links() }}
                </div>
            @endif
        @else
            <div class="ar-empty-state">
                <div class="ar-empty-icon">
                    <i class="bi bi-archive"></i>
                </div>
                <h3 class="ar-empty-title">Tidak ada arsip</h3>
                <p class="ar-empty-text">Belum ada surat yang diarsipkan dengan filter yang dipilih.</p>
                <a href="{{ route('admin-pusat.arsip') }}" class="ar-btn ar-btn-reset">
                    <i class="bi bi-arrow-clockwise"></i>
                    Reset Filter
                </a>
            </div>
        @endif
    </div>

</div>
@endsection
