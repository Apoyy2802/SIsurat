@extends('layouts.app')

@section('title', 'Daftar Tindak Lanjut')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/follow-ups.css') }}">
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
        <a href="#" class="nav-link active" onclick="toggleDropdown(event, 'notulensiDropdown')">
            <i class="bi bi-journal-text"></i>
            Notulensi
            <i class="bi bi-chevron-down dropdown-icon"></i>
        </a>
        <div class="nav-dropdown show" id="notulensiDropdown">
            <a href="{{ route('atasan-divisi.notulensi') }}" class="nav-dropdown-item">Daftar Notulensi</a>
            <a href="{{ route('atasan-divisi.tindak-lanjut') }}" class="nav-dropdown-item active">Tindak Lanjut</a>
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
<div class="follow-ups-container">
    <div class="page-header">
        <h1 class="page-title">Daftar Tindak Lanjut</h1>
    </div>

    @if(session('success'))
    <div class="alert alert-success">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
    </div>
    @endif

    <!-- Main Card -->
    <div class="content-card">
        <div class="card-header">
            <div>
                <h2 class="card-title">Monitoring Tindak Lanjut</h2>
                <p class="card-subtitle">Pantau progres tindak lanjut dari notulensi rapat divisi</p>
            </div>
        </div>

        <!-- Status Tabs -->
        <div class="status-tabs">
            <a href="{{ route('atasan-divisi.tindak-lanjut', ['status' => 'all']) }}" 
               class="tab-item {{ $status === 'all' ? 'active' : '' }}">
                Semua
                <span class="tab-count">{{ $pendingCount + $inProgressCount + $completedCount }}</span>
            </a>
            <a href="{{ route('atasan-divisi.tindak-lanjut', ['status' => 'pending']) }}" 
               class="tab-item {{ $status === 'pending' ? 'active' : '' }}">
                Menunggu
                <span class="tab-count">{{ $pendingCount }}</span>
            </a>
            <a href="{{ route('atasan-divisi.tindak-lanjut', ['status' => 'in_progress']) }}" 
               class="tab-item {{ $status === 'in_progress' ? 'active' : '' }}">
                Diproses
                <span class="tab-count">{{ $inProgressCount }}</span>
            </a>
            <a href="{{ route('atasan-divisi.tindak-lanjut', ['status' => 'completed']) }}" 
               class="tab-item {{ $status === 'completed' ? 'active' : '' }}">
                Selesai
                <span class="tab-count">{{ $completedCount }}</span>
            </a>
        </div>

        @if($followUps->count() > 0)
        <!-- Table -->
        <div class="table-responsive">
            <table class="follow-ups-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tugas</th>
                        <th>Notulensi Terkait</th>
                        <th>Ditugaskan Kepada</th>
                        <th>Tenggat Waktu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($followUps as $index => $followUp)
                    <tr class="{{ \Carbon\Carbon::parse($followUp->due_date)->isPast() && $followUp->status !== 'completed' ? 'row-overdue' : '' }}">
                        <td>{{ $followUps->firstItem() + $index }}</td>
                        <td>
                            <div class="task-text">{{ $followUp->task }}</div>
                            @if($followUp->notes)
                            <div class="task-notes">
                                <i class="bi bi-sticky"></i>
                                {{ $followUp->notes }}
                            </div>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('atasan-divisi.notulensi.detail', $followUp->meetingNote->id) }}" class="meeting-link">
                                {{ $followUp->meetingNote->title }}
                            </a>
                            <div class="meeting-date">
                                <i class="bi bi-calendar3"></i>
                                {{ \Carbon\Carbon::parse($followUp->meetingNote->meeting_date)->format('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="assignee-info">
                                <i class="bi bi-person-circle"></i>
                                {{ $followUp->assignedTo->name }}
                            </div>
                        </td>
                        <td>
                            <span class="due-date {{ \Carbon\Carbon::parse($followUp->due_date)->isPast() && $followUp->status !== 'completed' ? 'overdue' : '' }}">
                                {{ \Carbon\Carbon::parse($followUp->due_date)->format('d M Y') }}
                            </span>
                            @if(\Carbon\Carbon::parse($followUp->due_date)->isPast() && $followUp->status !== 'completed')
                            <div class="overdue-badge">
                                <i class="bi bi-exclamation-triangle-fill"></i>
                                Terlambat
                            </div>
                            @endif
                        </td>
                        <td>
                            @if($followUp->status === 'pending')
                            <span class="status-badge status-pending">
                                <i class="bi bi-clock"></i>
                                Menunggu
                            </span>
                            @elseif($followUp->status === 'in_progress')
                            <span class="status-badge status-progress">
                                <i class="bi bi-arrow-repeat"></i>
                                Diproses
                            </span>
                            @else
                            <span class="status-badge status-completed">
                                <i class="bi bi-check-circle-fill"></i>
                                Selesai
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons">
                                <a href="{{ route('atasan-divisi.notulensi.detail', $followUp->meetingNote->id) }}" 
                                   class="btn-action btn-view" 
                                   title="Lihat Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination Info -->
        <div class="pagination-info">
            Menampilkan {{ $followUps->firstItem() ?? 0 }} - {{ $followUps->lastItem() ?? 0 }} dari {{ $followUps->total() }} data
        </div>

        <!-- Pagination -->
        @if($followUps->hasPages())
        <div class="pagination-wrapper">
            {{ $followUps->links() }}
        </div>
        @endif

        @else
        <div class="empty-state">
            <div class="empty-icon">
                <i class="bi bi-clipboard-check"></i>
            </div>
            <h3 class="empty-title">Belum ada tindak lanjut</h3>
            <p class="empty-text">
                @if($status === 'pending')
                Tidak ada tugas yang menunggu untuk diproses.
                @elseif($status === 'in_progress')
                Tidak ada tugas yang sedang diproses.
                @elseif($status === 'completed')
                Belum ada tugas yang diselesaikan.
                @else
                Belum ada tindak lanjut yang dibuat dari notulensi rapat.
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
    
    allDropdowns.forEach(dd => {
        if (dd.id !== dropdownId) {
            dd.classList.remove('show');
        }
    });
    
    dropdown.classList.toggle('show');
}

document.addEventListener('click', function(event) {
    if (!event.target.closest('.nav-item')) {
        document.querySelectorAll('.nav-dropdown').forEach(dd => {
            dd.classList.remove('show');
        });
    }
});
</script>
@endsection
