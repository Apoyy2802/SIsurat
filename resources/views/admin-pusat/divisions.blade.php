@extends('layouts.app')

@section('title', 'Kelola Divisi - Admin Pusat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin-pusat-divisi.css') }}">
@endsection

@section('sidebar')
    @include('partials.sidebar-admin-pusat')
@endsection

@section('breadcrumb')
    <a href="{{ route('admin-pusat.dashboard') }}" class="breadcrumb-link">Dashboard</a>
    <span class="breadcrumb-separator">></span>
    <span class="breadcrumb-current">Kelola Divisi</span>
@endsection

@section('content')
<div class="admin-pusat-divisi-container">

    {{-- Validasi --}}
    @if($errors->any())
    <div class="dv-alert dv-alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Main Card --}}
    <div class="dv-card">

        {{-- Card Header --}}
        <div class="dv-card-header">
            <h1>Kelola Divisi</h1>
        </div>

        {{-- Card Body --}}
        <div class="dv-card-body">

            {{-- Toolbar: filter + tombol tambah --}}
            <div class="dv-toolbar">
                <form method="GET" action="{{ route('admin-pusat.divisi') }}" class="dv-toolbar-right">
                    <div class="dv-search">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" placeholder="Cari kode, nama, atau deskripsi..."
                               value="{{ request('search') }}">
                    </div>

                    <select name="status" class="dv-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>

                    <button type="submit" class="dv-btn dv-btn-secondary">
                        <i class="bi bi-funnel"></i>
                        Cari
                    </button>

                    @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin-pusat.divisi') }}" class="dv-btn dv-btn-secondary" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                    @endif

                    <button type="button" class="dv-btn dv-btn-primary" onclick="openDivisionModal()">
                        <i class="bi bi-plus-lg"></i>
                        Tambah Divisi
                    </button>
                </form>
            </div>

            {{-- Tabel Divisi --}}
            @if($divisions->count() > 0)
            <div class="dv-table-wrapper">
                <table class="dv-table">
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th>Kode</th>
                            <th>Nama Divisi</th>
                            <th>Deskripsi</th>
                            <th>User</th>
                            <th>Status</th>
                            <th class="col-aksi">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($divisions as $index => $divisionRow)
                        <tr>
                            <td class="col-no">{{ $divisions->firstItem() + $index }}</td>
                            <td>
                                <span class="dv-code">{{ $divisionRow->code }}</span>
                            </td>
                            <td>
                                <span class="dv-name">{{ $divisionRow->name }}</span>
                            </td>
                            <td>
                                <span class="dv-desc" title="{{ $divisionRow->description }}">
                                    {{ $divisionRow->description ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <span class="dv-users">{{ $divisionRow->users_count }} user</span>
                            </td>
                            <td>
                                @if($divisionRow->is_active)
                                <span class="dv-status">Aktif</span>
                                @else
                                <span class="dv-status inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="dv-action-group">
                                    {{-- Tombol Edit --}}
                                    <button type="button"
                                            class="dv-icon-btn dv-edit-btn"
                                            title="Edit Divisi"
                                            data-id="{{ $divisionRow->id }}"
                                            data-code="{{ e($divisionRow->code) }}"
                                            data-name="{{ e($divisionRow->name) }}"
                                            data-desc="{{ e($divisionRow->description) }}"
                                            data-active="{{ $divisionRow->is_active ? 1 : 0 }}"
                                            data-update-url="{{ route('admin-pusat.divisi.update', $divisionRow->id) }}"
                                            onclick="editDivision({{ $divisionRow->id }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    {{-- Tombol Kebab --}}
                                    <button type="button"
                                            class="dv-icon-btn"
                                            title="Aksi Lainnya"
                                            onclick="toggleDivisionMenu(event, {{ $divisionRow->id }})">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <div class="dv-menu" id="divisionMenu{{ $divisionRow->id }}">
                                        <button type="button" class="dv-menu-item" onclick="editDivision({{ $divisionRow->id }})">
                                            <i class="bi bi-pencil"></i>
                                            Edit Divisi
                                        </button>

                                        <form method="POST" action="{{ route('admin-pusat.divisi.toggle-status', $divisionRow->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="dv-menu-item">
                                                <i class="bi bi-{{ $divisionRow->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                                                {{ $divisionRow->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin-pusat.divisi.destroy', $divisionRow->id) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus divisi {{ e($divisionRow->name) }}? Kode surat yang belum dipakai akan ikut terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dv-menu-item danger">
                                                <i class="bi bi-trash3"></i>
                                                Hapus Divisi
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else

            <div class="dv-empty-state">
                <i class="bi bi-diagram-3 dv-empty-icon"></i>
                <h3 class="dv-empty-title">Belum ada divisi</h3>
                <p class="dv-empty-text">
                    @if(request()->hasAny(['search', 'status']))
                        Tidak ada divisi yang sesuai dengan filter yang dipilih.
                    @else
                        Silakan tambahkan divisi baru dengan tombol "Tambah Divisi".
                    @endif
                </p>
            </div>
            @endif

            {{-- Footer: info data + pagination --}}
            <div class="dv-card-footer">
                <span class="dv-pagination-info">
                    Menampilkan {{ $divisions->firstItem() ?? 0 }} - {{ $divisions->lastItem() ?? 0 }} dari {{ $divisions->total() }} data
                </span>

                {{-- Pagination selalu tampil (tombol disabled saat 1 halaman) --}}
                <div class="dv-pagination">
                    {{-- Sebelumnya --}}
                    @if($divisions->onFirstPage())
                    <span class="dv-page-btn disabled"><i class="bi bi-chevron-left"></i></span>
                    @else
                    <a href="{{ $divisions->previousPageUrl() }}" class="dv-page-btn" title="Sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    @endif

                    {{-- Nomor halaman (window ±2 halaman + elipsis) --}}
                    @php
                        $lastPage   = $divisions->lastPage();
                        $current    = $divisions->currentPage();
                        $pageFrom   = max(1, min($current - 2, $lastPage - 4));
                        $pageTo     = min($lastPage, max($current + 2, 5));
                    @endphp

                    @if($pageFrom > 1)
                        <a href="{{ $divisions->url(1) }}" class="dv-page-btn">1</a>
                        @if($pageFrom > 2)
                            <span class="dv-page-dots">&hellip;</span>
                        @endif
                    @endif

                    @for($page = $pageFrom; $page <= $pageTo; $page++)
                        @if($page == $current)
                        <span class="dv-page-btn active">{{ $page }}</span>
                        @else
                        <a href="{{ $divisions->url($page) }}" class="dv-page-btn">{{ $page }}</a>
                        @endif
                    @endfor

                    @if($pageTo < $lastPage)
                        @if($pageTo < $lastPage - 1)
                            <span class="dv-page-dots">&hellip;</span>
                        @endif
                        <a href="{{ $divisions->url($lastPage) }}" class="dv-page-btn">{{ $lastPage }}</a>
                    @endif

                    {{-- Berikutnya --}}
                    @if($divisions->hasMorePages())
                    <a href="{{ $divisions->nextPageUrl() }}" class="dv-page-btn" title="Berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    @else
                    <span class="dv-page-btn disabled"><i class="bi bi-chevron-right"></i></span>
                    @endif
                </div>
            </div>

        </div>{{-- end .dv-card-body --}}
    </div>{{-- end .dv-card --}}

{{-- Modal Tambah / Edit Divisi --}}
<div class="dv-modal-overlay" id="divisionModal" onclick="closeDivisionModalOutside(event)">
    <div class="dv-modal" role="dialog" aria-modal="true" aria-labelledby="divisionModalTitle">
        <div class="dv-modal-header">
            <h3 class="dv-modal-title" id="divisionModalTitle">Tambah Divisi</h3>
            <button type="button" class="dv-modal-close" onclick="closeDivisionModal()" title="Tutup">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin-pusat.divisi.store') }}" id="divisionForm">
            @csrf
            <input type="hidden" name="_method" value="POST" id="divisionFormMethod">
            <input type="hidden" name="_editing_id" value="{{ old('_editing_id') }}" id="divisionEditingId">

            <div class="dv-modal-body">
                <div class="dv-form-grid">
                    <div class="dv-form-group">
                        <label class="dv-label" for="dv_code">Kode <span class="dv-required">*</span></label>
                        <input type="text" id="dv_code" name="code" class="dv-input" maxlength="20"
                               value="{{ old('code') }}" placeholder="cth: LPQ" required
                               oninput="this.value = this.value.toUpperCase()">
                        <div class="dv-hint">Kode unik, maks. 20 karakter (huruf/angka).</div>
                    </div>

                    <div class="dv-form-group">
                        <label class="dv-label" for="dv_name">Nama Divisi <span class="dv-required">*</span></label>
                        <input type="text" id="dv_name" name="name" class="dv-input"
                               value="{{ old('name') }}" placeholder="cth: Lembaga Pendidikan Al-Quran" required>
                    </div>

                    <div class="dv-form-group full-width">
                        <label class="dv-label" for="dv_description">Deskripsi</label>
                        <textarea id="dv_description" name="description" class="dv-textarea" rows="3" maxlength="1000"
                                  placeholder="Penjelasan singkat tentang divisi ini...">{{ old('description') }}</textarea>
                        <div class="dv-hint"><span id="dvDescCounter">0</span>/1000 karakter</div>
                    </div>

                    <div class="dv-form-group full-width">
                        <label class="dv-checkbox-row" for="dv_is_active">
                            <input type="checkbox" id="dv_is_active" name="is_active" value="1"
                                   {{ $errors->any() ? (old('is_active') ? 'checked' : '') : 'checked' }}>
                            Divisi aktif (dapat dipilih pada form user & surat)
                        </label>
                    </div>
                </div>
            </div>

            <div class="dv-modal-footer">
                <button type="button" class="dv-btn dv-btn-secondary" onclick="closeDivisionModal()">Batal</button>
                <button type="submit" class="dv-btn dv-btn-primary" id="dvSubmitBtn">
                    <i class="bi bi-check-circle"></i>
                    Simpan Divisi
                </button>
            </div>
        </form>
    </div>
</div>


</div>{{-- end .admin-pusat-divisi-container --}}

<script>
    const divisionModal = document.getElementById('divisionModal');
    const divisionForm = document.getElementById('divisionForm');
    const divisionFormMethod = document.getElementById('divisionFormMethod');
    const divisionEditingId = document.getElementById('divisionEditingId');
    const divisionSubmitBtn = document.getElementById('dvSubmitBtn');
    const divisionModalTitle = document.getElementById('divisionModalTitle');
    const divisionDescInput = document.getElementById('dv_description');
    const divisionDescCounter = document.getElementById('dvDescCounter');
    const divisionStoreUrl = "{{ route('admin-pusat.divisi.store') }}";

    // Update counter deskripsi
    function updateDescCounter() {
        divisionDescCounter.textContent = divisionDescInput.value.length;
    }
    divisionDescInput.addEventListener('input', updateDescCounter);

    // Mode tambah divisi (form kosong)
    function openDivisionModal() {
        divisionForm.reset();
        divisionForm.action = divisionStoreUrl;
        divisionFormMethod.value = 'POST';
        divisionEditingId.value = '';
        divisionModalTitle.textContent = 'Tambah Divisi';
        divisionSubmitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Simpan Divisi';
        document.getElementById('dv_is_active').checked = true;
        updateDescCounter();
        showDivisionModal();
    }

    // Mode edit divisi (diisi dari data baris tabel)
    function editDivision(id) {
        const source = document.querySelector('.dv-edit-btn[data-id="' + id + '"]');
        if (!source) return;

        // Reset dulu, baru set method/action PUT (reset akan mengembalikan
        // value default input _method, jadi harus sebelum openDivisionModalForEdit)
        divisionForm.reset();
        openDivisionModalForEdit(id, source.dataset.updateUrl);

        document.getElementById('dv_code').value = source.dataset.code || '';
        document.getElementById('dv_name').value = source.dataset.name || '';
        divisionDescInput.value = source.dataset.desc || '';
        document.getElementById('dv_is_active').checked = source.dataset.active === '1';
        updateDescCounter();
    }

    // Buka modal dalam mode edit; keepValues = true dipakai saat validasi gagal
    function openDivisionModalForEdit(id, updateUrl, keepValues) {
        divisionForm.action = updateUrl || ("{{ url('admin-pusat/divisi') }}/" + id);
        divisionFormMethod.value = 'PUT';
        divisionEditingId.value = id;
        divisionModalTitle.textContent = 'Edit Divisi';
        divisionSubmitBtn.innerHTML = '<i class="bi bi-check-circle"></i> simpan perubahan';
        if (!keepValues) {
            divisionDescInput.value = '';
        }
        showDivisionModal();
    }

    function showDivisionModal() {
        divisionModal.classList.add('show');
        document.body.style.overflow = 'hidden';
        closeAllDivisionMenus();
    }

    function closeDivisionModal() {
        divisionModal.classList.remove('show');
        document.body.style.overflow = '';
    }

    function closeDivisionModalOutside(event) {
        if (event.target === divisionModal) {
            closeDivisionModal();
        }
    }

    // Dropdown kebab per baris
    function toggleDivisionMenu(event, id) {
        event.stopPropagation();
        const menu = document.getElementById('divisionMenu' + id);
        if (!menu) return;

        const isOpen = menu.classList.contains('show');
        closeAllDivisionMenus();

        if (!isOpen) {
            menu.classList.add('show');
        }
    }

    function closeAllDivisionMenus() {
        document.querySelectorAll('.dv-menu').forEach(function (menu) {
            menu.classList.remove('show');
        });
    }

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.dv-action-group')) {
            closeAllDivisionMenus();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAllDivisionMenus();
            closeDivisionModal();
        }
    });

    // Buka kembali modal otomatis ketika validasi gagal
    @if($errors->any())
        @if(old('_editing_id'))
            openDivisionModalForEdit({{ (int) old('_editing_id') }},
                "{{ url('admin-pusat/divisi') }}/{{ (int) old('_editing_id') }}", true);
            updateDescCounter();
        @else
            showDivisionModal();
            updateDescCounter();
        @endif
    @endif
</script>
@endsection