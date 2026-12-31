@extends('layouts.app')

@section('title', 'Kelola Kode Surat - Admin Pusat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin-pusat-kode-surat.css') }}">
@endsection

@section('sidebar')
    @include('partials.sidebar-admin-pusat')
@endsection

@section('breadcrumb')
    <a href="{{ route('admin-pusat.dashboard') }}" class="breadcrumb-link">Dashboard</a>
    <span class="breadcrumb-separator">></span>
    <span class="breadcrumb-current">Kelola Kode Surat</span>
@endsection

@section('content')
<div class="admin-pusat-kode-surat-container">

    @if($errors->any())
    <div class="ks-alert ks-alert-error"><i class="bi bi-exclamation-triangle-fill"></i><div>@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div></div>
    @endif

    <div class="ks-card">
        <div class="ks-card-header"><h1>Kelola Kode Surat</h1></div>
        <div class="ks-card-body">

            {{-- Toolbar: filter + tombol tambah --}}
            <div class="ks-toolbar">
                <form method="GET" action="{{ route('admin-pusat.kode-surat') }}" class="ks-toolbar-right">
                    <div class="ks-search"><i class="bi bi-search"></i><input type="text" name="search" placeholder="Cari kode, nama, atau deskripsi..." value="{{ request('search') }}"></div>
                    <select name="division" class="ks-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Divisi</option>
                        @foreach($divisions as $div)<option value="{{ $div->id }}" {{ request('division') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>@endforeach
                    </select>
                    <select name="status" class="ks-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    <button type="submit" class="ks-btn ks-btn-secondary"><i class="bi bi-funnel"></i> Cari</button>
                    @if(request()->hasAny(['search', 'division', 'status']))
                    <a href="{{ route('admin-pusat.kode-surat') }}" class="ks-btn ks-btn-secondary" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
                    @endif
                    <button type="button" class="ks-btn ks-btn-primary" onclick="openCodeModal()"><i class="bi bi-plus-lg"></i> Tambah Kode Surat</button>
                </form>
            </div>

            @if($letterCodes->count() > 0)
            <div class="ks-table-wrapper">
                <table class="ks-table">
                    <thead><tr><th class="col-no">No</th><th>Kode</th><th>Nama</th><th>Divisi</th><th>Format</th><th>Surat</th><th>Status</th><th class="col-aksi">Aksi</th></tr></thead>
                    <tbody>
                    @foreach($letterCodes as $index => $lc)
                        <tr>
                            <td class="col-no">{{ $letterCodes->firstItem() + $index }}</td>
                            <td><span class="ks-code">{{ $lc->code }}</span></td>
                            <td><span class="ks-name">{{ $lc->name }}</span></td>
                            <td><span class="ks-division">{{ $lc->division->name ?? '-' }}</span></td>
                            <td><span class="ks-format" title="{{ $lc->format }}">{{ $lc->format }}</span></td>
                            <td><span class="ks-users">{{ $lc->letters_count }} surat</span></td>
                            <td><span class="ks-status{{ $lc->is_active ? '' : ' inactive' }}">{{ $lc->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td><div class="ks-action-group">
                                <button type="button" class="ks-icon-btn ks-edit-btn" title="Edit Kode Surat" onclick="editCode({{ $lc->id }})"
                                        data-id="{{ $lc->id }}" data-code="{{ e($lc->code) }}" data-name="{{ e($lc->name) }}" data-division="{{ $lc->division_id }}"
                                        data-format="{{ e($lc->format) }}" data-desc="{{ e($lc->description) }}" data-active="{{ $lc->is_active ? 1 : 0 }}" data-update-url="{{ route('admin-pusat.kode-surat.update', $lc->id) }}"><i class="bi bi-pencil"></i></button>
                                <button type="button" class="ks-icon-btn" title="Aksi Lainnya" onclick="toggleCodeMenu(event, {{ $lc->id }})"><i class="bi bi-three-dots-vertical"></i></button>
                                <div class="ks-menu" id="codeMenu{{ $lc->id }}">
                                    <button type="button" class="ks-menu-item" onclick="editCode({{ $lc->id }})"><i class="bi bi-pencil"></i> Edit Kode Surat</button>
                                    <form method="POST" action="{{ route('admin-pusat.kode-surat.toggle-status', $lc->id) }}">@csrf @method('PATCH')
                                        <button type="submit" class="ks-menu-item"><i class="bi bi-{{ $lc->is_active ? 'toggle-on' : 'toggle-off' }}"></i> {{ $lc->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                                    <form method="POST" action="{{ route('admin-pusat.kode-surat.destroy', $lc->id) }}" onsubmit="return confirm('Yakin ingin menghapus kode surat {{ e($lc->code) }}? Nomor urut terakhir akan ikut terhapus.');">@csrf @method('DELETE')
                                        <button type="submit" class="ks-menu-item danger"><i class="bi bi-trash3"></i> Hapus Kode Surat</button></form>
                                </div>
                            </div></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div class="ks-empty-state">
                <i class="bi bi-code-square ks-empty-icon"></i>
                <h3 class="ks-empty-title">Belum ada kode surat</h3>
                <p class="ks-empty-text">{{ request()->hasAny(['search', 'division', 'status']) ? 'Tidak ada kode surat yang sesuai dengan filter yang dipilih.' : 'Silakan tambahkan kode surat baru melalui tombol Tambah Kode Surat.' }}</p>
            </div>
            @endif

            {{-- Footer: info jumlah data + pagination selalu terlihat --}}
            <div class="ks-card-footer">
                <span class="ks-pagination-info">Menampilkan {{ $letterCodes->firstItem() ?? 0 }} - {{ $letterCodes->lastItem() ?? 0 }} dari {{ $letterCodes->total() }} data</span>
                <div class="ks-pagination">
                    @php $last = $letterCodes->lastPage(); $cur = $letterCodes->currentPage(); $from = max(1, min($cur - 2, $last - 4)); $to = min($last, max($cur + 2, 5)); @endphp
                    @if($letterCodes->onFirstPage())<span class="ks-page-btn disabled"><i class="bi bi-chevron-left"></i></span>@else<a href="{{ $letterCodes->previousPageUrl() }}" class="ks-page-btn" title="Sebelumnya"><i class="bi bi-chevron-left"></i></a>@endif
                    @if($from > 1)<a href="{{ $letterCodes->url(1) }}" class="ks-page-btn">1</a>@if($from > 2)<span class="ks-page-dots">&hellip;</span>@endif>@endif
                    @for($p = $from; $p <= $to; $p++)
                    @if($p == $cur)<span class="ks-page-btn active">{{ $p }}</span>@else<a href="{{ $letterCodes->url($p) }}" class="ks-page-btn">{{ $p }}</a>@endif
                    @endfor
                    @if($to < $last)@if($to < $last - 1)<span class="ks-page-dots">&hellip;</span>@endif<a href="{{ $letterCodes->url($last) }}" class="ks-page-btn">{{ $last }}</a>@endif
                    @if($letterCodes->hasMorePages())<a href="{{ $letterCodes->nextPageUrl() }}" class="ks-page-btn" title="Berikutnya"><i class="bi bi-chevron-right"></i></a>@else<span class="ks-page-btn disabled"><i class="bi bi-chevron-right"></i></span>@endif
                </div>
            </div>

        </div>{{-- end .ks-card-body --}}
    </div>{{-- end .ks-card --}}

    {{-- Modal Tambah / Edit --}}
    <div class="ks-modal-overlay" id="codeModal" onclick="closeCodeModalOutside(event)">
        <div class="ks-modal" role="dialog" aria-modal="true" aria-labelledby="codeModalTitle">
            <div class="ks-modal-header">
                <h3 class="ks-modal-title" id="codeModalTitle">Tambah Kode Surat</h3><button type="button" class="ks-modal-close" onclick="closeCodeModal()" title="Tutup">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin-pusat.kode-surat.store') }}" id="codeForm">@csrf
                <input type="hidden" name="_method" value="POST" id="codeFormMethod"><input type="hidden" name="_editing_id" value="{{ old('_editing_id') }}" id="codeEditingId">
                <div class="ks-modal-body"><div class="ks-form-grid">
                    <div class="ks-form-group">
                        <label class="ks-label" for="ks_code">Kode <span class="ks-required">*</span></label>
                        <input type="text" id="ks_code" name="code" class="ks-input" maxlength="200" value="{{ old('code') }}" placeholder="cth: LPQ/SK" title="Maks. 200 karakter, unik untuk semua divisi." required oninput="this.value = this.value.toUpperCase()"></div>
                    <div class="ks-form-group"><label class="ks-label" for="ks_name">Nama <span class="ks-required">*</span></label>
                        <input type="text" id="ks_name" name="name" class="ks-input" value="{{ old('name') }}" placeholder="cth: Surat Keputusan" required></div>
                    <div class="ks-form-group">
                        <label class="ks-label" for="ks_division">Divisi <span class="ks-required">*</span></label>
                        <select id="ks_division" name="division_id" class="ks-input" required>
                            <option value="">Pilih divisi...</option>
                            @foreach($divisions as $div)<option value="{{ $div->id }}" {{ old('division_id') == $div->id ? 'selected' : '' }}>{{ $div->name }}</option>@endforeach
                        </select></div>
                    <div class="ks-form-group">
                        <label class="ks-label" for="ks_format">Format Nomor <span class="ks-required">*</span></label>
                        <input type="text" id="ks_format" name="format" class="ks-input" value="{{ old('format', '{code}/{number}/{month}/{year}') }}" placeholder="{code}/{number}/{month}/{year}" required></div>
                    <div class="ks-form-group full-width">
                        <label class="ks-label" for="ks_desc">Deskripsi</label>
                        <textarea id="ks_desc" name="description" class="ks-textarea" rows="2" maxlength="1000" placeholder="Penjelasan singkat tentang kode surat ini...">{{ old('description') }}</textarea></div>
                    <div class="ks-form-group full-width"><label class="ks-checkbox-row" for="ks_is_active">
                        <input type="checkbox" id="ks_is_active" name="is_active" value="1" {{ $errors->any() ? (old('is_active') ? 'checked' : '') : 'checked' }}> Kode surat aktif (dapat dipilih pada form pembuatan surat)</label></div>
                </div></div>
                <div class="ks-modal-footer">
                    <button type="button" class="ks-btn ks-btn-secondary" onclick="closeCodeModal()">Batal</button><button type="submit" class="ks-btn ks-btn-primary" id="ksSubmitBtn"><i class="bi bi-check-circle"></i> Simpan Kode Surat</button>
                </div>
            </form>
        </div>
    </div>

</div>{{-- end .admin-pusat-kode-surat-container --}}

<script>
    const m = document.getElementById('codeModal'), f = document.getElementById('codeForm');
    const fm = document.getElementById('codeFormMethod'), eid = document.getElementById('codeEditingId'), sb = document.getElementById('ksSubmitBtn'), mt = document.getElementById('codeModalTitle');
    const storeUrl = "{{ route('admin-pusat.kode-surat.store') }}", baseUrl = "{{ url('admin-pusat/kode-surat') }}";
    function showCodeModal() { m.classList.add('show'); document.body.style.overflow = 'hidden'; closeAllCodeMenus(); }
    function closeCodeModal() { m.classList.remove('show'); document.body.style.overflow = ''; }
    function closeCodeModalOutside(e) { if (e.target === m) closeCodeModal(); }

    // Buka modal mode tambah (reset form dulu supaya bersih)
    function openCodeModal() {
        f.reset(); f.action = storeUrl; fm.value = 'POST'; eid.value = '';
        mt.textContent = 'Tambah Kode Surat';
        sb.innerHTML = '<i class="bi bi-check-circle"></i> Simpan Kode Surat';
        document.getElementById('ks_is_active').checked = true;
        showCodeModal();
    }

    function editCode(id) {
        const s = document.querySelector('.ks-edit-btn[data-id="' + id + '"]');
        if (!s) return;
        f.reset(); // reset SEBELUM set _method=PUT (reset mengembalikan value default input _method)
        f.action = s.dataset.updateUrl; fm.value = 'PUT'; eid.value = id;
        mt.textContent = 'Edit Kode Surat';
        sb.innerHTML = '<i class="bi bi-check-circle"></i> simpan perubahan';
        document.getElementById('ks_code').value = s.dataset.code || '';
        document.getElementById('ks_name').value = s.dataset.name || '';
        document.getElementById('ks_division').value = s.dataset.division || '';
        document.getElementById('ks_format').value = s.dataset.format || '';
        document.getElementById('ks_desc').value = s.dataset.desc || '';
        document.getElementById('ks_is_active').checked = s.dataset.active === '1';
        showCodeModal();
    }

    function toggleCodeMenu(e, id) {
        e.stopPropagation();
        const menu = document.getElementById('codeMenu' + id); if (!menu) return;
        const open = menu.classList.contains('show'); closeAllCodeMenus();
        if (!open) menu.classList.add('show');
    }
    function closeAllCodeMenus() { document.querySelectorAll('.ks-menu').forEach(x => x.classList.remove('show')); }
    document.addEventListener('click', e => { if (!e.target.closest('.ks-action-group')) closeAllCodeMenus(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeAllCodeMenus(); closeCodeModal(); } });

    // Buka kembali modal otomatis saat validasi gagal (nilai input sudah dirender oleh old())
    @if($errors->any())
    @if(old('_editing_id'))
    f.action = baseUrl + '/{{ (int) old('_editing_id') }}'; fm.value = 'PUT'; eid.value = {{ (int) old('_editing_id') }}; mt.textContent = 'Edit Kode Surat'; showCodeModal();
    @else
    showCodeModal();
    @endif
    @endif
</script>
@endsection