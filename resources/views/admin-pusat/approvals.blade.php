@extends('layouts.app')

@section('title', 'Persetujuan Surat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/approvals.css') }}">
@endsection

@section('sidebar')
    @include('partials.sidebar-admin-pusat')
@endsection

@section('breadcrumb')
    <a href="{{ route('admin-pusat.dashboard') }}" class="breadcrumb-link">Dashboard</a>
    <span class="breadcrumb-separator">></span>
    <span class="breadcrumb-current">Persetujuan Surat</span>
@endsection

@section('content')
<div class="approvals-container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Persetujuan Surat (Admin Pusat)</h1>
            <nav class="breadcrumb">
                <span class="breadcrumb-text">Persetujuan</span>
                <span class="breadcrumb-separator">></span>
                <span class="breadcrumb-current">Daftar Pengajuan</span>
            </nav>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        {{ session('error') }}
    </div>
    @endif

    <!-- Tabs & Filters -->
    <div class="approvals-header">
        <div class="tabs-container">
            <a href="{{ route('admin-pusat.pengajuan', ['status' => 'pending']) }}" 
               class="tab-item {{ $status === 'pending' ? 'active' : '' }}">
                <span class="tab-label">Menunggu Persetujuan</span>
                <span class="tab-badge badge-pending">{{ $pendingCount }}</span>
            </a>
            <a href="{{ route('admin-pusat.pengajuan', ['status' => 'approved']) }}" 
               class="tab-item {{ $status === 'approved' ? 'active' : '' }}">
                <span class="tab-label">Disetujui</span>
                <span class="tab-badge badge-approved">{{ $approvedCount }}</span>
            </a>
            <a href="{{ route('admin-pusat.pengajuan', ['status' => 'rejected']) }}" 
               class="tab-item {{ $status === 'rejected' ? 'active' : '' }}">
                <span class="tab-label">Ditolak</span>
                <span class="tab-badge badge-rejected">{{ $rejectedCount }}</span>
            </a>
        </div>

        <div class="filters-row">
            <!-- Division Filter -->
            <form method="GET" action="{{ route('admin-pusat.pengajuan') }}" class="filter-form">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="hidden" name="search" value="{{ request('search') }}">
                
                <select name="division" class="filter-select" onchange="this.form.submit()">
                    <option value="">Semua Divisi</option>
                    @foreach($divisions as $division)
                    <option value="{{ $division->id }}" {{ $divisionId == $division->id ? 'selected' : '' }}>
                        {{ $division->name }} ({{ $division->code }})
                    </option>
                    @endforeach
                </select>
            </form>

            <!-- Search -->
            <form method="GET" action="{{ route('admin-pusat.pengajuan') }}" class="search-form">
                <input type="hidden" name="status" value="{{ $status }}">
                <input type="hidden" name="division" value="{{ $divisionId }}">
                <div class="search-input-wrapper">
                    <i class="bi bi-search search-icon"></i>
                    <input 
                        type="text" 
                        name="search" 
                        class="search-input" 
                        placeholder="Cari nomor surat atau perihal..."
                        value="{{ request('search') }}"
                    >
                </div>
                <button type="submit" class="btn btn-search">Cari</button>
            </form>
        </div>
    </div>

    <!-- Daftar Pengajuan -->
    <div class="approvals-card">
        <div class="card-header">
            <h2 class="card-title">
                Daftar Pengajuan Surat
                @if($status === 'pending')
                    - Menunggu Persetujuan
                @elseif($status === 'approved')
                    - Disetujui
                @else
                    - Ditolak
                @endif
            </h2>
            <p class="card-subtitle">Menampilkan {{ $letters->firstItem() ?? 0 }} - {{ $letters->lastItem() ?? 0 }} dari {{ $letters->total() }} data</p>
        </div>

        @if($letters->count() > 0)
        <div class="table-responsive">
            <table class="approvals-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Surat</th>
                        <th>Perihal</th>
                        <th>Divisi</th>
                        <th>Pengaju</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($letters as $index => $letter)
                    <tr>
                        <td>{{ $letters->firstItem() + $index }}</td>
                        <td>
                            <div class="letter-code">
                                <i class="bi bi-file-earmark-text"></i>
                                <span>{{ $letter->letter_number }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="subject-text">
                                {{ \Str::limit($letter->subject, 50) }}
                            </div>
                        </td>
                        <td>
                            <div class="division-badge-cell">
                                {{ $letter->division->code }}
                            </div>
                        </td>
                        <td>
                            <div class="user-info-cell">
                                <span class="user-name">{{ $letter->creator->name }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="date-cell">
                                {{ \Carbon\Carbon::parse($letter->letter_date)->format('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('admin-pusat.surat.print', $letter->id) }}"
                                   class="btn-action btn-preview-pdf"
                                   title="Preview PDF Surat"
                                   target="_blank">
                                    <i class="bi bi-file-earmark-pdf"></i>
                                    Preview
                                </a>
                                <a href="{{ route('admin-pusat.pengajuan.detail', $letter->id) }}" 
                                   class="btn-action btn-view" 
                                   title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                    Lihat
                                </a>
                                @if($status === 'pending')
                                <a href="{{ route('admin-pusat.pengajuan.detail', $letter->id) }}" 
                                   class="btn-action btn-approve" 
                                   title="Approve">
                                    <i class="bi bi-check-circle"></i>
                                    Approve
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($letters->hasPages())
        <div class="pagination-wrapper">
            {{ $letters->appends(request()->query())->links() }}
        </div>
        @endif

        @else
        <div class="empty-state">
            <div class="empty-icon">
                @if($status === 'pending')
                    <i class="bi bi-inbox"></i>
                @elseif($status === 'approved')
                    <i class="bi bi-check-circle"></i>
                @else
                    <i class="bi bi-x-circle"></i>
                @endif
            </div>
            <h3 class="empty-title">Tidak ada data</h3>
            <p class="empty-text">
                @if($status === 'pending')
                    Tidak ada surat yang menunggu persetujuan saat ini.
                @elseif($status === 'approved')
                    Belum ada surat yang disetujui.
                @else
                    Belum ada surat yang ditolak.
                @endif
            </p>
        </div>
        @endif
    </div>
</div>
@endsection
