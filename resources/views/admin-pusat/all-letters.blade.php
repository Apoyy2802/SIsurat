@extends('layouts.app')

@section('title', 'Semua Surat - Admin Pusat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin-pusat-semua-surat.css') }}">
@endsection

@section('sidebar')
    @include('partials.sidebar-admin-pusat')
@endsection

@section('breadcrumb')
    <a href="{{ route('admin-pusat.dashboard') }}" class="breadcrumb-link">Dashboard</a>
    <span class="breadcrumb-separator">></span>
    <span class="breadcrumb-current">Semua Surat</span>
@endsection

@section('content')
<div class="admin-pusat-semua-surat-container">

    <div class="ss-card">
        <div class="ss-card-header"><h1>Semua Surat</h1></div>
        <div class="ss-card-body">

            {{-- Toolbar: search + filter divisi / tipe / status --}}
            <div class="ss-toolbar">
                <form method="GET" action="{{ route('admin-pusat.semua-surat') }}" class="ss-toolbar-right">
                    <div class="ss-search"><i class="bi bi-search"></i><input type="text" name="search" placeholder="Cari nomor surat atau perihal..." value="{{ request('search') }}"></div>
                    <select name="division" class="ss-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Divisi</option>
                        @foreach($divisions as $div)<option value="{{ $div->id }}" {{ request('division') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>@endforeach
                    </select>
                    <select name="type" class="ss-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Tipe</option>
                        <option value="incoming" {{ request('type') === 'incoming' ? 'selected' : '' }}>Surat Masuk</option>
                        <option value="outgoing" {{ request('type') === 'outgoing' ? 'selected' : '' }}>Surat Keluar</option>
                    </select>
                    <select name="status" class="ss-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Disetujui</option>
                        <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                        <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Diarsipkan</option>
                    </select>
                    <button type="submit" class="ss-btn ss-btn-secondary"><i class="bi bi-funnel"></i> Cari</button>
                    @if(request()->hasAny(['search', 'division', 'type', 'status']))
                    <a href="{{ route('admin-pusat.semua-surat') }}" class="ss-btn ss-btn-secondary" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                </form>
            </div>

            @if($letters->count() > 0)
            <div class="ss-table-wrapper">
                <table class="ss-table">
                    <thead><tr><th class="col-no">No</th><th>Nomor Surat</th><th>Perihal</th><th>Divisi</th><th>Tipe</th><th>Status</th><th>Tanggal</th><th class="col-aksi">Aksi</th></tr></thead>
                    <tbody>
                    @foreach($letters as $index => $letter)
                        <tr>
                            <td class="col-no">{{ $letters->firstItem() + $index }}</td>
                            <td><span class="ss-num">{{ $letter->letter_number }}</span></td>
                            <td><span class="ss-subject" title="{{ $letter->subject }}">{{ $letter->subject }}</span></td>
                            <td><span class="ss-division">{{ $letter->division->name ?? '-' }}</span></td>
                            <td><span class="ss-type t-{{ $letter->type }}">{{ $letter->type === 'incoming' ? 'Masuk' : 'Keluar' }}</span></td>
                            <td><span class="ss-status s-{{ $letter->status }}">{{ ['draft' => 'Draft', 'pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'archived' => 'Diarsipkan'][$letter->status] ?? $letter->status }}</span></td>
                            <td><span class="ss-date">{{ $letter->letter_date->format('d M Y') }}</span></td>
                            <td class="col-aksi">
                                <a href="{{ route('admin-pusat.pengajuan.detail', $letter->id) }}" class="ss-icon-btn" title="Lihat Detail"><i class="bi bi-eye"></i></a>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="ss-empty-state">
                <i class="bi bi-envelope-x ss-empty-icon"></i>
                <h3 class="ss-empty-title">Belum ada surat</h3>
                <p class="ss-empty-text">{{ request()->hasAny(['search', 'division', 'type', 'status']) ? 'Tidak ada surat yang sesuai dengan filter yang dipilih.' : 'Belum ada surat yang terdaftar di sistem.' }}</p>
            </div>
            @endif

            {{-- Footer: info jumlah data + pagination selalu terlihat --}}
            <div class="ss-card-footer">
                <span class="ss-pagination-info">Menampilkan {{ $letters->firstItem() ?? 0 }} - {{ $letters->lastItem() ?? 0 }} dari {{ $letters->total() }} data</span>
                <div class="ss-pagination">
                    @php $last = $letters->lastPage(); $cur = $letters->currentPage(); $from = max(1, min($cur - 2, $last - 4)); $to = min($last, max($cur + 2, 5)); @endphp
                    @if($letters->onFirstPage())<span class="ss-page-btn disabled"><i class="bi bi-chevron-left"></i></span>@else<a href="{{ $letters->previousPageUrl() }}" class="ss-page-btn" title="Sebelumnya"><i class="bi bi-chevron-left"></i></a>@endif
                    @if($from > 1)<a href="{{ $letters->url(1) }}" class="ss-page-btn">1</a>@if($from > 2)<span class="ss-page-dots">&hellip;</span>@endif>@endif
                    @for($p = $from; $p <= $to; $p++)
                    @if($p == $cur)<span class="ss-page-btn active">{{ $p }}</span>@else<a href="{{ $letters->url($p) }}" class="ss-page-btn">{{ $p }}</a>@endif
                    @endfor
                    @if($to < $last)@if($to < $last - 1)<span class="ss-page-dots">&hellip;</span>@endif<a href="{{ $letters->url($last) }}" class="ss-page-btn">{{ $last }}</a>@endif
                    @if($letters->hasMorePages())<a href="{{ $letters->nextPageUrl() }}" class="ss-page-btn" title="Berikutnya"><i class="bi bi-chevron-right"></i></a>@else<span class="ss-page-btn disabled"><i class="bi bi-chevron-right"></i></span>@endif
                </div>
            </div>

        </div>{{-- end .ss-card-body --}}
    </div>{{-- end .ss-card --}}

</div>
@endsection