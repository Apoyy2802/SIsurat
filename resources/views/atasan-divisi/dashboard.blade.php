@extends('layouts.app')

@section('title', 'Dashboard Atasan Divisi')

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('atasan-divisi.dashboard') }}" class="nav-link active">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>
    </div>
    
    <!-- Pengajuan Surat dengan Dropdown -->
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
    Dashboard
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard Atasan Divisi - {{ auth()->user()->division->name ?? 'Belum Ada Divisi' }}</h1>
    <p class="page-subtitle">Selamat datang, {{ auth()->user()->name ?? 'Atasan Divisi' }}</p>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <!-- Pengajuan Menunggu -->
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #f59e0b;">
            <div class="stats-icon" style="background: #fef3c7; color: #f59e0b;">
                <i class="bi bi-envelope"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Pengajuan Menunggu Persetujuan</div>
                <div class="stats-value">{{ $pendingLetters->count() }}</div>
                <div class="stats-subtext">Menunggu tindakan Anda</div>
            </div>
        </div>
    </div>

    <!-- Surat Disetujui -->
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

    <!-- Surat Ditolak -->
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #ef4444;">
            <div class="stats-icon" style="background: #fee2e2; color: #ef4444;">
                <i class="bi bi-x-circle-fill"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Surat Ditolak</div>
                <div class="stats-value">{{ $totalRejected }}</div>
                <div class="stats-subtext">Bulan ini</div>
            </div>
        </div>
    </div>

    <!-- Notulensi -->
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #3b82f6;">
            <div class="stats-icon" style="background: #dbeafe; color: #3b82f6;">
                <i class="bi bi-journal-text"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Notulensi Terbaru</div>
                <div class="stats-value">{{ $recentMeetings->count() }}</div>
                <div class="stats-subtext">Dari divisi Anda</div>
            </div>
        </div>
    </div>
</div>

<!-- Pengajuan Surat Menunggu -->
<div class="card-custom">
    <div class="card-header-custom">
        <h5 class="card-title">Pengajuan Surat Menunggu Persetujuan</h5>
        <a href="{{ route('atasan-divisi.pengajuan', ['status' => 'pending']) }}" class="link-primary">Lihat Semua Pengajuan</a>
    </div>

    <div class="card-body-custom">
        @if($pendingLetters->count())
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Nomor Surat</th>
                            <th>Perihal</th>
                            <th>Pengirim</th>
                            <th>Tanggal</th>
                            <th style="text-align: center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pendingLetters as $letter)
                        <tr>
                            <td><strong>{{ $letter->letter_number }}</strong></td>
                            <td>{{ \Str::limit($letter->subject, 50) }}</td>
                            <td>{{ $letter->creator->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($letter->letter_date)->format('d/m/Y') }}</td>
                            <td style="text-align: center;">
                                <a href="{{ route('atasan-divisi.pengajuan.detail', $letter->id) }}" class="badge-action badge-view me-2">Lihat</a>
                                <form method="POST" action="{{ route('atasan-divisi.pengajuan.approve', $letter->id) }}" style="display: inline-block;" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui surat ini?');">
                                    @csrf
                                    <button type="submit" class="badge-action badge-setujui me-2" style="border: none;">Setujui</button>
                                </form>
                                <a href="{{ route('atasan-divisi.pengajuan.detail', $letter->id) }}" class="badge-action badge-tolak">Tolak</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>Tidak ada surat menunggu persetujuan</p>
            </div>
        @endif
    </div>
</div>

<!-- Row for Notulensi & Tindak Lanjut -->
<div class="row g-4 mt-0">
    <!-- Notulensi Terbaru -->
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="card-title">Notulensi Terbaru dari Divisi</h5>
                <a href="{{ route('atasan-divisi.notulensi') }}" class="link-primary">Lihat Semua Notulensi</a>
            </div>

            <div class="card-body-custom">
                @if($recentMeetings->count())
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Nomor Notulen</th>
                                    <th>Judul Rapat</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentMeetings as $meeting)
                                <tr>
                                    <td><strong>{{ $meeting->meeting_number }}</strong></td>
                                    <td>{{ \Str::limit($meeting->title, 40) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($meeting->meeting_date)->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-journal-text"></i>
                        <p>Belum ada notulensi</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tindak Lanjut -->
    <div class="col-lg-6">
        <div class="card-custom">
            <div class="card-header-custom">
                <h5 class="card-title">Tindak Lanjut yang Perlu Dimonitor</h5>
                <a href="{{ route('atasan-divisi.tindak-lanjut') }}" class="link-primary">Lihat Semua Tindak Lanjut</a>
            </div>

            <div class="card-body-custom">
                @if($meetingsNeedingFollowUp->count())
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>Tugas</th>
                                    <th>Ditugaskan Ke</th>
                                    <th>Status</th>
                                    <th>Deadline</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($meetingsNeedingFollowUp as $followUp)
                                <tr>
                                    <td>{{ \Str::limit($followUp->task, 40) }}</td>
                                    <td>{{ $followUp->assignedTo->name }}</td>
                                    <td>
                                        <span class="badge-status badge-pending">{{ ucfirst($followUp->status) }}</span>
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($followUp->due_date)->format('d/m/Y') }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <i class="bi bi-list-check"></i>
                        <p>Tidak ada tindak lanjut yang perlu dimonitor</p>
                    </div>
                @endif
            </div>
        </div>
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