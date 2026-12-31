@extends('layouts.app')

@section('title', 'Persetujuan Surat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/approvals.css') }}">
@endsection

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('atasan-divisi.dashboard') }}" class="nav-link">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>
    </div>
    
    <!-- Pengajuan Surat dengan Dropdown -->
    <div class="nav-item">
        <a href="#" class="nav-link active" onclick="toggleDropdown(event, 'pengajuanDropdown')">
            <i class="bi bi-file-earmark-check"></i>
            Pengajuan Surat
            <i class="bi bi-chevron-down dropdown-icon"></i>
        </a>
        <div class="nav-dropdown show" id="pengajuanDropdown">
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'pending']) }}" 
               class="nav-dropdown-item {{ $status === 'pending' ? 'active' : '' }}">
                Menunggu Persetujuan
            </a>
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'approved']) }}" 
               class="nav-dropdown-item {{ $status === 'approved' ? 'active' : '' }}">
                Disetujui
            </a>
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'rejected']) }}" 
               class="nav-dropdown-item {{ $status === 'rejected' ? 'active' : '' }}">
                Ditolak
            </a>
        </div>
    </div>

    <!-- Notulensi dengan Dropdown -->
    <div class="nav-item">
        <a href="#" class="nav-link" onclick="toggleDropdown(event, 'notulensiDropdown')">
            <i class="bi bi-journal-text"></i>
            Notulensi
            <i class="bi bi-chevron-down dropdown-icon"></i>
        </a>
        <div class="nav-dropdown" id="notulensiDropdown">
            <a href="{{ route('atasan-divisi.notulensi') }}" class="nav-dropdown-item">Daftar Notulensi</a>
            <a href="{{ route('atasan-divisi.tindak-lanjut') }}" class="nav-dropdown-item">Tindak Lanjut</a>
        </div>
    </div>

    <div class="nav-item">
        <a href="{{ route('atasan-divisi.arsip') }}" class="nav-link {{ Request::routeIs('atasan-divisi.arsip') ? 'active' : '' }}">
            <i class="bi bi-archive"></i>
            Arsip
        </a>
    </div>

    <div class="nav-item">
        <a href="{{ route('atasan-divisi.pengaturan') }}" class="nav-link {{ Request::routeIs('atasan-divisi.pengaturan') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            Pengaturan
        </a>
    </div>
@endsection

@section('breadcrumb')
    <a href="{{ route('atasan-divisi.dashboard') }}" class="breadcrumb-link">Dashboard</a>
    <span class="breadcrumb-separator">></span>
    <span class="breadcrumb-current">Persetujuan Surat</span>
@endsection

@section('content')
<div class="approvals-container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Persetujuan Surat (Atasan Divisi)</h1>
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

    <!-- Tabs & Search -->
    <div class="approvals-header">
        <div class="tabs-container">
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'pending']) }}" 
               class="tab-item {{ $status === 'pending' ? 'active' : '' }}">
                <span class="tab-label">Menunggu Persetujuan</span>
                <span class="tab-badge badge-pending">{{ $pendingCount }}</span>
            </a>
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'approved']) }}" 
               class="tab-item {{ $status === 'approved' ? 'active' : '' }}">
                <span class="tab-label">Disetujui</span>
                <span class="tab-badge badge-approved">{{ $approvedCount }}</span>
            </a>
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'rejected']) }}" 
               class="tab-item {{ $status === 'rejected' ? 'active' : '' }}">
                <span class="tab-label">Ditolak</span>
                <span class="tab-badge badge-rejected">{{ $rejectedCount }}</span>
            </a>
        </div>

        <div class="search-container">
            <form method="GET" action="{{ route('atasan-divisi.pengajuan') }}" class="search-form">
                <input type="hidden" name="status" value="{{ $status }}">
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
                            <div class="user-info-cell">
                                <span class="user-name">{{ $letter->creator->name }}</span>
                                <span class="division-badge">{{ $letter->division->code }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="date-cell">
                                {{ \Carbon\Carbon::parse($letter->letter_date)->format('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('atasan-divisi.pengajuan.detail', $letter->id) }}" 
                                   class="btn-action btn-view" 
                                   title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                    Lihat
                                </a>
                                @if($status === 'pending')
                                <a href="{{ route('atasan-divisi.pengajuan.detail', $letter->id) }}" 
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

<script>
function toggleDropdown(event, dropdownId) {
    event.preventDefault();
    const dropdown = document.getElementById(dropdownId);
    const allDropdowns = document.querySelectorAll('.nav-dropdown');
    
    // Close all other dropdowns
    allDropdowns.forEach(dd => {
        if (dd.id !== dropdownId) {
            dd.classList.remove('show');
        }
    });
    
    // Toggle current dropdown
    dropdown.classList.toggle('show');
}

// Close dropdown when clicking outside
document.addEventListener('click', function(event) {
    if (!event.target.closest('.nav-item')) {
        document.querySelectorAll('.nav-dropdown').forEach(dd => {
            dd.classList.remove('show');
        });
    }
});
</script>
@endsection
