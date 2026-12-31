@extends('layouts.app')

@section('title', 'Arsip Surat')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/archives.css') }}">
@endsection

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('atasan-divisi.dashboard') }}" class="nav-link">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>
    </div>

    <div class="nav-item">
        <a href="#" class="nav-link" onclick="toggleDropdown(event, 'pengajuanDropdown')">
            <i class="bi bi-file-earmark-check"></i>
            Pengajuan Surat
            <i class="bi bi-chevron-down dropdown-icon"></i>
        </a>
        <div class="nav-dropdown" id="pengajuanDropdown">
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'pending']) }}" class="nav-dropdown-item">Menunggu Persetujuan</a>
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'approved']) }}" class="nav-dropdown-item">Disetujui</a>
            <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'rejected']) }}" class="nav-dropdown-item">Ditolak</a>
        </div>
    </div>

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

@section('content')
<div class="archives-container">
    <div class="page-header">
        <div>
            <h1 class="page-title">Arsip Surat</h1>
            <nav class="breadcrumb">
                <a href="{{ route('atasan-divisi.dashboard') }}" class="breadcrumb-link">Dashboard</a>
                <span class="breadcrumb-separator">></span>
                <span class="breadcrumb-current">Arsip</span>
            </nav>
        </div>
    </div>

    <div class="filter-card">
        <form method="GET" action="{{ route('atasan-divisi.arsip') }}" class="filter-form">
            <div class="filter-grid">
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
                        placeholder="Nomor surat, perihal..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="filter-group">
                    <label for="type" class="filter-label">
                        <i class="bi bi-funnel"></i>
                        Jenis Surat
                    </label>
                    <select name="type" id="type" class="filter-select">
                        <option value="">Semua Jenis</option>
                        <option value="incoming" {{ request('type') == 'incoming' ? 'selected' : '' }}>Surat Masuk</option>
                        <option value="outgoing" {{ request('type') == 'outgoing' ? 'selected' : '' }}>Surat Keluar</option>
                    </select>
                </div>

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
                <a href="{{ route('atasan-divisi.arsip') }}" class="btn btn-reset">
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

    <div class="archives-card">
        <div class="archives-header">
            <div class="archives-info">
                <h2 class="archives-title">Daftar Arsip Surat</h2>
                <p class="archives-count">{{ $archives->total() }} surat diarsipkan</p>
            </div>
        </div>

        @if($archives->count() > 0)
            <div class="table-responsive">
                <table class="archives-table">
                    <thead>
                        <tr>
                            <th>Nomor Surat</th>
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
                                    <div class="letter-number">
                                        <i class="bi bi-file-earmark-text"></i>
                                        <span>{{ $letter->letter_number }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($letter->type == 'incoming')
                                        <span class="type-badge type-incoming">
                                            <i class="bi bi-inbox"></i>
                                            Masuk
                                        </span>
                                    @else
                                        <span class="type-badge type-outgoing">
                                            <i class="bi bi-send"></i>
                                            Keluar
                                        </span>
                                    @endif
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
                                        <a href="{{ route('letter.verify', ['letter' => $letter->id]) }}" class="btn-action btn-view" title="Lihat Detail" target="_blank">
                                            <i class="bi bi-eye"></i>
                                        </a>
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

            @if($archives->hasPages())
                <div class="pagination-wrapper">
                    {{ $archives->links() }}
                </div>
            @endif
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="bi bi-archive"></i>
                </div>
                <h3 class="empty-title">Tidak ada arsip</h3>
                <p class="empty-text">Belum ada surat yang diarsipkan dengan filter yang dipilih.</p>
                <a href="{{ route('atasan-divisi.arsip') }}" class="btn btn-reset">
                    <i class="bi bi-arrow-clockwise"></i>
                    Reset Filter
                </a>
            </div>
        @endif
    </div>
</div>

<script>
    function toggleDropdown(event, dropdownId) {
        event.preventDefault();

        const dropdown = document.getElementById(dropdownId);
        if (!dropdown) return;

        // Tutup dropdown lain
        document.querySelectorAll('.nav-dropdown').forEach(function (dd) {
            if (dd.id !== dropdownId) {
                dd.classList.remove('show');
            }
        });

        // Toggle dropdown yang diklik
        dropdown.classList.toggle('show');
    }

    // Tutup semua dropdown saat klik di luar sidebar
    document.addEventListener('click', function (event) {
        if (!event.target.closest('.nav-item')) {
            document.querySelectorAll('.nav-dropdown').forEach(function (dd) {
                dd.classList.remove('show');
            });
        }
    });
</script>
@endsection
