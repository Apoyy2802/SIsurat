@extends('layouts.app')

@section('title', 'Kelola User - Admin Pusat')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/admin-pusat-users.css') }}">
@endsection

@section('sidebar')
    @include('partials.sidebar-admin-pusat')
@endsection

@section('breadcrumb')
    <a href="{{ route('admin-pusat.dashboard') }}" class="breadcrumb-link">Dashboard</a>
    <span class="breadcrumb-separator">></span>
    <span class="breadcrumb-current">Kelola User</span>
@endsection

@section('content')
<div class="admin-pusat-users-container">

    {{-- Validasi --}}
    @if($errors->any())
    <div class="um-alert um-alert-error">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
            @endforeach
        </div>
    </div>
    @endif

    {{-- Main Card --}}
    <div class="um-card">

        {{-- Card Header --}}
        <div class="um-card-header">
            <h1>Kelola User</h1>
        </div>

        {{-- Card Body --}}
        <div class="um-card-body">

            {{-- Toolbar: filter + tombol tambah --}}
            <div class="um-toolbar">
                <form method="GET" action="{{ route('admin-pusat.users') }}" class="um-toolbar-right">
                    <div class="um-search">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" placeholder="Cari nama, email, atau telepon..."
                               value="{{ request('search') }}">
                    </div>
                    <select name="role" class="um-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        @foreach($roles as $role)
                        <option value="{{ $role->id }}" {{ (string) request('role') === (string) $role->id ? 'selected' : '' }}>
                            {{ $role->display_name }}
                        </option>
                        @endforeach
                    </select>

                    <select name="division" class="um-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Divisi</option>
                        @foreach($divisions as $division)
                        <option value="{{ $division->id }}" {{ (string) request('division') === (string) $division->id ? 'selected' : '' }}>
                            {{ $division->code }}
                        </option>
                        @endforeach
                    </select>

                    <select name="status" class="um-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>

                    <button type="submit" class="um-btn um-btn-secondary">
                        <i class="bi bi-funnel"></i>
                        Cari
                    </button>

                    @if(request()->hasAny(['search', 'role', 'division', 'status']))
                    <a href="{{ route('admin-pusat.users') }}" class="um-btn um-btn-secondary" title="Reset filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                    @endif

                    <button type="button" class="um-btn um-btn-primary" onclick="openUserModal()">
                        <i class="bi bi-plus-lg"></i>
                        Tambah User
                    </button>
                </form>
            </div>

            {{-- Tabel User --}}
            @if($users->count() > 0)
            <div class="um-table-wrapper">
                <table class="um-table">
                    <thead>
                        <tr>
                            <th class="col-no">No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Divisi</th>
                            <th>Status</th>
                            <th class="col-aksi">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $index => $userRow)
                        <tr>
                            <td class="col-no">{{ $users->firstItem() + $index }}</td>
                            <td>
                                <span class="um-name">{{ $userRow->name }}</span>
                            </td>
                            <td>
                                <span class="um-email">{{ $userRow->email }}</span>
                            </td>
                            <td>{{ $userRow->role->display_name ?? '-' }}</td>
                            <td>
                                @if($userRow->division)
                                    {{ $userRow->division->code }}
                                @elseif($userRow->role && $userRow->role->name === 'admin_pusat')
                                    Pusat
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                @if($userRow->is_active)
                                <span class="um-status">Aktif</span>
                                @else
                                <span class="um-status inactive">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="um-action-group">
                                    {{-- Tombol Edit --}}
                                    <button type="button"
                                            class="um-icon-btn um-edit-btn"
                                            title="Edit User"
                                            data-id="{{ $userRow->id }}"
                                            data-name="{{ e($userRow->name) }}"
                                            data-email="{{ e($userRow->email) }}"
                                            data-phone="{{ e($userRow->phone) }}"
                                            data-role="{{ $userRow->role_id }}"
                                            data-division="{{ $userRow->division_id }}"
                                            data-active="{{ $userRow->is_active ? 1 : 0 }}"
                                            data-update-url="{{ route('admin-pusat.users.update', $userRow->id) }}"
                                            onclick="editUser({{ $userRow->id }})">
                                        <i class="bi bi-pencil"></i>
                                    </button>

                                    {{-- Tombol Kebab --}}
                                    <button type="button"
                                            class="um-icon-btn"
                                            title="Aksi Lainnya"
                                            onclick="toggleUserMenu(event, {{ $userRow->id }})">
                                        <i class="bi bi-three-dots-vertical"></i>
                                    </button>
                                    <div class="um-menu" id="userMenu{{ $userRow->id }}">
                                        <button type="button" class="um-menu-item" onclick="editUser({{ $userRow->id }})">
                                            <i class="bi bi-pencil"></i>
                                            Edit User
                                        </button>

                                        <form method="POST" action="{{ route('admin-pusat.users.toggle-status', $userRow->id) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="um-menu-item">
                                                <i class="bi bi-{{ $userRow->is_active ? 'toggle-on' : 'toggle-off' }}"></i>
                                                {{ $userRow->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form method="POST" action="{{ route('admin-pusat.users.destroy', $userRow->id) }}"
                                              onsubmit="return confirm('Yakin ingin menghapus user {{ e($userRow->name) }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="um-menu-item danger">
                                                <i class="bi bi-trash3"></i>
                                                Hapus User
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
            <div class="um-empty-state">
                <i class="bi bi-people um-empty-icon"></i>
                <h3 class="um-empty-title">Belum ada user</h3>
                <p class="um-empty-text">
                    @if(request()->hasAny(['search', 'role', 'division', 'status']))
                        Tidak ada user yang sesuai dengan filter yang dipilih.
                    @else
                        Silakan tambahkan user baru dengan tombol "Tambah User".
                    @endif
                </p>
            </div>
            @endif

            {{-- Footer: info data + pagination --}}
            <div class="um-card-footer">
                <span class="um-pagination-info">
                    Menampilkan {{ $users->firstItem() ?? 0 }} - {{ $users->lastItem() ?? 0 }} dari {{ $users->total() }} data
                </span>

                {{-- Pagination selalu tampil (tombol disabled saat 1 halaman) --}}
                <div class="um-pagination">
                    {{-- Sebelumnya --}}
                    @if($users->onFirstPage())
                    <span class="um-page-btn disabled"><i class="bi bi-chevron-left"></i></span>
                    @else
                    <a href="{{ $users->previousPageUrl() }}" class="um-page-btn" title="Sebelumnya">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                    @endif

                    {{-- Nomor halaman (window ±2 halaman + elipsis) --}}
                    @php
                        $lastPage   = $users->lastPage();
                        $current    = $users->currentPage();
                        $pageFrom   = max(1, min($current - 2, $lastPage - 4));
                        $pageTo     = min($lastPage, max($current + 2, 5));
                    @endphp

                    @if($pageFrom > 1)
                        <a href="{{ $users->url(1) }}" class="um-page-btn">1</a>
                        @if($pageFrom > 2)
                            <span class="um-page-dots">&hellip;</span>
                        @endif
                    @endif

                    @for($page = $pageFrom; $page <= $pageTo; $page++)
                        @if($page == $current)
                        <span class="um-page-btn active">{{ $page }}</span>
                        @else
                        <a href="{{ $users->url($page) }}" class="um-page-btn">{{ $page }}</a>
                        @endif
                    @endfor

                    @if($pageTo < $lastPage)
                        @if($pageTo < $lastPage - 1)
                            <span class="um-page-dots">&hellip;</span>
                        @endif
                        <a href="{{ $users->url($lastPage) }}" class="um-page-btn">{{ $lastPage }}</a>
                    @endif

                    {{-- Berikutnya --}}
                    @if($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}" class="um-page-btn" title="Berikutnya">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                    @else
                    <span class="um-page-btn disabled"><i class="bi bi-chevron-right"></i></span>
                    @endif
                </div>
            </div>

        </div>{{-- end .um-card-body --}}
    </div>{{-- end .um-card --}}


{{-- Modal Tambah / Edit User --}}
<div class="um-modal-overlay" id="userModal" onclick="closeUserModalOutside(event)">
    <div class="um-modal" role="dialog" aria-modal="true" aria-labelledby="userModalTitle">
        <div class="um-modal-header">
            <h3 class="um-modal-title" id="userModalTitle">Tambah User</h3>
            <button type="button" class="um-modal-close" onclick="closeUserModal()" title="Tutup">&times;</button>
        </div>

        <form method="POST" action="{{ route('admin-pusat.users.store') }}" id="userForm">
            @csrf
            <input type="hidden" name="_method" value="POST" id="userFormMethod">
            <input type="hidden" name="_editing_id" value="{{ old('_editing_id') }}" id="userEditingId">

            <div class="um-modal-body">
                <div class="um-form-grid">
                    <div class="um-form-group full-width">
                        <label class="um-label" for="um_name">Nama <span class="um-required">*</span></label>
                        <input type="text" id="um_name" name="name" class="um-input"
                               value="{{ old('name') }}" placeholder="Nama lengkap user" required>
                    </div>

                    <div class="um-form-group">
                        <label class="um-label" for="um_email">Email <span class="um-required">*</span></label>
                        <input type="email" id="um_email" name="email" class="um-input"
                               value="{{ old('email') }}" placeholder="nama@rahman.or.id" required>
                    </div>

                    <div class="um-form-group">
                        <label class="um-label" for="um_phone">No. Telepon</label>
                        <input type="text" id="um_phone" name="phone" class="um-input"
                               value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                    </div>

                    <div class="um-form-group">
                        <label class="um-label" for="um_role">Role <span class="um-required">*</span></label>
                        <select id="um_role" name="role_id" class="um-select" required>
                            <option value="">-- Pilih Role --</option>
                            @foreach($roles as $role)
                            <option value="{{ $role->id }}" {{ (string) old('role_id') === (string) $role->id ? 'selected' : '' }}>
                                {{ $role->display_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="um-form-group">
                        <label class="um-label" for="um_division">Divisi</label>
                        <select id="um_division" name="division_id" class="um-select">
                            <option value="">- Tanpa Divisi (Pusat) -</option>
                            @foreach($divisions as $division)
                            <option value="{{ $division->id }}" {{ (string) old('division_id') === (string) $division->id ? 'selected' : '' }}>
                                {{ $division->code }} - {{ $division->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="um-form-group">
                        <label class="um-label" for="um_password">
                            Password <span class="um-required" id="umPasswordRequired">*</span>
                        </label>
                        <input type="password" id="um_password" name="password" class="um-input" autocomplete="new-password">
                        <div class="um-hint" id="umPasswordHint">Minimal 8 karakter.</div>
                    </div>

                    <div class="um-form-group">
                        <label class="um-label" for="um_password_confirmation">Konfirmasi Password</label>
                        <input type="password" id="um_password_confirmation" name="password_confirmation"
                               class="um-input" autocomplete="new-password">
                    </div>

                    <div class="um-form-group full-width">
                        <label class="um-checkbox-row" for="um_is_active">
                            <input type="checkbox" id="um_is_active" name="is_active" value="1"
                                   {{ $errors->any() ? (old('is_active') ? 'checked' : '') : 'checked' }}>
                            Akun aktif (dapat login ke sistem)
                        </label>
                    </div>
                </div>
            </div>

            <div class="um-modal-footer">
                <button type="button" class="um-btn um-btn-secondary" onclick="closeUserModal()">Batal</button>
                <button type="submit" class="um-btn um-btn-primary" id="umSubmitBtn">
                    <i class="bi bi-check-circle"></i>
                    Simpan User
                </button>
            </div>
        </form>
    </div>
</div>


</div>{{-- end .admin-pusat-users-container --}}

<script>
    const userModal = document.getElementById('userModal');
    const userForm = document.getElementById('userForm');
    const userFormMethod = document.getElementById('userFormMethod');
    const userEditingId = document.getElementById('userEditingId');
    const userPasswordRequired = document.getElementById('umPasswordRequired');
    const userPasswordHint = document.getElementById('umPasswordHint');
    const userPasswordInput = document.getElementById('um_password');
    const userSubmitBtn = document.getElementById('umSubmitBtn');
    const userModalTitle = document.getElementById('userModalTitle');
    const storeUrl = "{{ route('admin-pusat.users.store') }}";

    // Mode tambah user (form kosong, password wajib)
    function openUserModal() {
        userForm.reset();
        userForm.action = storeUrl;
        userFormMethod.value = 'POST';
        userEditingId.value = '';
        userModalTitle.textContent = 'Tambah User';
        userSubmitBtn.innerHTML = '<i class="bi bi-check-circle"></i> Simpan User';
        userPasswordRequired.style.display = '';
        userPasswordInput.required = true;
        userPasswordHint.textContent = 'Minimal 8 karakter.';
        document.getElementById('um_is_active').checked = true;
        showUserModal();
    }

    // Mode edit user (diisi dari data baris tabel)
    function editUser(id) {
        const source = document.querySelector('.um-edit-btn[data-id="' + id + '"]');
        if (!source) return;

        // Reset dulu, baru set method/action PUT (reset akan mengembalikan
        // value default input _method, jadi harus sebelum openUserModalForEdit)
        userForm.reset();
        openUserModalForEdit(id, source.dataset.updateUrl);

        document.getElementById('um_name').value = source.dataset.name || '';
        document.getElementById('um_email').value = source.dataset.email || '';
        document.getElementById('um_phone').value = source.dataset.phone || '';
        document.getElementById('um_role').value = source.dataset.role || '';
        document.getElementById('um_division').value = source.dataset.division || '';
        document.getElementById('um_is_active').checked = source.dataset.active === '1';
    }

    // Buka modal dalam mode edit; keepValues = true dipakai saat validasi gagal
    function openUserModalForEdit(id, updateUrl, keepValues) {
        userForm.action = updateUrl || ("{{ url('admin-pusat/users') }}/" + id);
        userFormMethod.value = 'PUT';
        userEditingId.value = id;
        userModalTitle.textContent = 'Edit User';
        userSubmitBtn.innerHTML = '<i class="bi bi-check-circle"></i> simpan perubahan';
        userPasswordRequired.style.display = 'none';
        userPasswordInput.required = false;
        userPasswordHint.textContent = 'Biarkan kosong jika tidak ingin mengubah password.';
        if (!keepValues) {
            userPasswordInput.value = '';
            document.getElementById('um_password_confirmation').value = '';
        }
        showUserModal();
    }

    function showUserModal() {
        userModal.classList.add('show');
        document.body.style.overflow = 'hidden';
        closeAllUserMenus();
    }

    function closeUserModal() {
        userModal.classList.remove('show');
        document.body.style.overflow = '';
    }

    function closeUserModalOutside(event) {
        if (event.target === userModal) {
            closeUserModal();
        }
    }

    // Dropdown kebab per baris
    function toggleUserMenu(event, id) {
        event.stopPropagation();
        const menu = document.getElementById('userMenu' + id);
        if (!menu) return;

        const isOpen = menu.classList.contains('show');
        closeAllUserMenus();

        if (!isOpen) {
            menu.classList.add('show');
        }
    }

    function closeAllUserMenus() {
        document.querySelectorAll('.um-menu').forEach(function (menu) {
            menu.classList.remove('show');
        });
    }

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.um-action-group')) {
            closeAllUserMenus();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAllUserMenus();
            closeUserModal();
        }
    });

    // Buka kembali modal otomatis ketika validasi gagal
    @if($errors->any())
        @if(old('_editing_id'))
            openUserModalForEdit({{ (int) old('_editing_id') }},
                "{{ url('admin-pusat/users') }}/{{ (int) old('_editing_id') }}", true);
        @else
            showUserModal();
        @endif
    @endif
</script>
@endsection

