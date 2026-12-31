@extends('layouts.app')

@section('title', 'Surat Keluar')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/outgoing-letters.css') }}">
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
<div class="outgoing-letters-container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Surat Keluar</h1>
            <nav class="breadcrumb">
                <a href="{{ route('admin-divisi.dashboard') }}" class="breadcrumb-link">Surat</a>
                <span class="breadcrumb-separator">></span>
                <span class="breadcrumb-current">Surat Keluar</span>
            </nav>
        </div>
        <div class="header-actions">
            <a href="{{ route('admin-divisi.surat.create') }}" class="btn btn-create">
                <i class="bi bi-plus-circle"></i>
                Buat Surat Baru
            </a>
        </div>
    </div>

    <!-- Filter & Search Section -->
    <div class="filter-card">
        <form method="GET" action="{{ route('admin-divisi.surat.keluar') }}" class="filter-form">
            <div class="filter-grid">
                <!-- Search -->
                <div class="filter-group">
                    <label for="search" class="filter-label">
                        <i class="bi bi-search"></i>
                        Cari Surat
                    </label>
                    <input 
                        type="text" 
                        name="search" 
                        id="search" 
                        class="filter-input"
                        placeholder="Nomor surat, perihal, penerima..."
                        value="{{ request('search') }}"
                    >
                </div>

                <!-- Status Filter -->
                <div class="filter-group">
                    <label for="status" class="filter-label">
                        <i class="bi bi-funnel"></i>
                        Status
                    </label>
                    <select name="status" id="status" class="filter-select">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                    </select>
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
                <a href="{{ route('admin-divisi.surat.keluar') }}" class="btn btn-reset">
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

    <!-- Letters List -->
    <div class="letters-card">
        <div class="letters-header">
            <div class="letters-info">
                <h2 class="letters-title">Daftar Surat Keluar</h2>
                <p class="letters-count">{{ $letters->total() }} surat ditemukan</p>
            </div>
        </div>

        @if($letters->count() > 0)
        <div class="table-responsive">
            <table class="letters-table">
                <thead>
                    <tr>
                        <th>Nomor Surat</th>
                        <th>Penerima</th>
                        <th>Perihal</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($letters as $letter)
                    <tr>
                        <td>
                            <div class="letter-number">
                                <i class="bi bi-file-earmark-text"></i>
                                <span>{{ $letter->letter_number }}</span>
                            </div>
                        </td>
                        <td>
                            <div class="recipient-info">
                                <strong>{{ $letter->recipient ?? 'N/A' }}</strong>
                                <small>Dibuat oleh: {{ $letter->creator->name }}</small>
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
                        </td>
                        <td>
                            <div class="action-buttons">
                                {{-- Tombol Print --}}
                                @if($letter->signature_type === 'manual')
                                    {{-- Manual: bisa langsung cetak --}}
                                    <a href="{{ route('admin-divisi.surat.print', $letter->id) }}"
                                       class="btn-action btn-print"
                                       title="Cetak Surat"
                                       target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                @elseif($letter->signature_type === 'qr_code' && $letter->status === 'approved')
                                    {{-- QR Code: hanya jika sudah disetujui --}}
                                    <a href="{{ route('admin-divisi.surat.print', $letter->id) }}"
                                       class="btn-action btn-print"
                                       title="Cetak Surat (QR Code)"
                                       target="_blank">
                                        <i class="bi bi-printer"></i>
                                    </a>
                                @elseif($letter->signature_type === 'qr_code')
                                    {{-- QR Code: belum disetujui, tombol disabled --}}
                                    <span class="btn-action btn-print-disabled"
                                          title="Menunggu persetujuan untuk cetak QR Code">
                                        <i class="bi bi-printer"></i>
                                    </span>
                                @else
                                    {{-- Belum set signature type, disable --}}
                                    <span class="btn-action btn-print-disabled"
                                          title="Tipe tanda tangan belum dipilih">
                                        <i class="bi bi-printer"></i>
                                    </span>
                                @endif

                                @if($letter->status == 'draft')
                                <a href="{{ route('admin-divisi.surat.edit', $letter->id) }}" class="btn-action btn-edit" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button type="button" class="btn-action btn-delete" title="Hapus" onclick="confirmDelete({{ $letter->id }})">
                                    <i class="bi bi-trash"></i>
                                </button>
                                @endif
                                @if($letter->attachment)
                                <a href="{{ Storage::url($letter->attachment) }}" class="btn-action btn-download" title="Download Lampiran" target="_blank">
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

        <!-- Pagination -->
        @if($letters->hasPages())
        <div class="pagination-wrapper">
            {{ $letters->links() }}
        </div>
        @endif

        @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-send"></i>
            </div>
            <h3 class="empty-title">Tidak ada surat keluar</h3>
            <p class="empty-text">Belum ada surat keluar yang ditemukan dengan filter yang dipilih.</p>
            <div class="empty-actions">
                <a href="{{ route('admin-divisi.surat.keluar') }}" class="btn btn-reset">
                    <i class="bi bi-arrow-clockwise"></i>
                    Reset Filter
                </a>
                <a href="{{ route('admin-divisi.surat.create') }}" class="btn btn-create">
                    <i class="bi bi-plus-circle"></i>
                    Buat Surat Baru
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus surat ini? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form id="deleteForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function confirmDelete(letterId) {
        const deleteForm = document.getElementById('deleteForm');
        deleteForm.action = `/admin-divisi/surat/${letterId}`;
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    }
</script>
@endsection
