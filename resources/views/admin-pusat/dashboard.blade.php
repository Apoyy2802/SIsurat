@extends('layouts.app')

@section('title', 'Dashboard Admin Pusat')

@section('sidebar')
    @include('partials.sidebar-admin-pusat')
@endsection

@section('breadcrumb')
    Dashboard
@endsection

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard Admin Pusat</h1>
    <p class="page-subtitle">Selamat datang, {{ auth()->user()->name }}</p>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #3b82f6;">
            <div class="stats-icon" style="background: #dbeafe; color: #3b82f6;">
                <i class="bi bi-inbox-fill"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Surat Masuk</div>
                <div class="stats-value">{{ $totalIncoming }}</div>
                <div class="stats-subtext">Total sistem</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #10b981;">
            <div class="stats-icon" style="background: #d1fae5; color: #10b981;">
                <i class="bi bi-send-fill"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Surat Keluar</div>
                <div class="stats-value">{{ $totalOutgoing }}</div>
                <div class="stats-subtext">Total sistem</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #f59e0b;">
            <div class="stats-icon" style="background: #fef3c7; color: #f59e0b;">
                <i class="bi bi-clock-history"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Menunggu Approval</div>
                <div class="stats-value">{{ $pendingApprovals }}</div>
                <div class="stats-subtext">Perlu tindakan</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stats-card" style="border-left-color: #8b5cf6;">
            <div class="stats-icon" style="background: #ede9fe; color: #8b5cf6;">
                <i class="bi bi-diagram-3-fill"></i>
            </div>
            <div class="stats-content">
                <div class="stats-label">Divisi Aktif</div>
                <div class="stats-value">{{ $activeDivisions }}</div>
                <div class="stats-subtext">Total divisi</div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Per Divisi -->
<div class="card-custom">
    <div class="card-header-custom">
        <h5 class="card-title">Statistik Surat Per Divisi</h5>
    </div>
    <div class="card-body-custom">
        @if($divisionStats->count() > 0)
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Divisi</th>
                    <th>Masuk</th>
                    <th>Keluar</th>
                    <th>Pending</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($divisionStats as $division)
                <tr>
                    <td><strong>{{ $division->name }} ({{ $division->code }})</strong></td>
                    <td>{{ $division->incoming_count }}</td>
                    <td>{{ $division->outgoing_count }}</td>
                    <td>
                        @if($division->pending_count > 0)
                            <span class="badge-status badge-submitted">{{ $division->pending_count }}</span>
                        @else
                            <span class="text-muted">0</span>
                        @endif
                    </td>
                    <td><strong>{{ $division->incoming_count + $division->outgoing_count }}</strong></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <i class="bi bi-inbox"></i>
            <p>Belum ada data divisi</p>
        </div>
        @endif
    </div>
</div>

<!-- Aktivitas Sistem -->
<div class="card-custom mt-4">
    <div class="card-header-custom">
        <h5 class="card-title">Aktivitas Sistem Terbaru</h5>
        <a href="#" class="link-primary">Lihat Semua Aktivitas</a>
    </div>
    <div class="card-body-custom">
        @if($recentActivities->count() > 0)
        <table class="table-custom">
            <thead>
                <tr>
                    <th>Pengguna</th>
                    <th>Aktivitas</th>
                    <th>Divisi</th>
                    <th>Waktu</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentActivities as $activity)
                <tr>
                    <td>{{ $activity['user'] }}</td>
                    <td>{{ $activity['action'] }}</td>
                    <td>
                        <span class="badge-status badge-draft">{{ $activity['division'] }}</span>
                    </td>
                    <td>{{ $activity['time']->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @else
        <div class="empty-state">
            <i class="bi bi-activity"></i>
            <p>Belum ada aktivitas</p>
        </div>
        @endif
    </div>
</div>
@endsection
