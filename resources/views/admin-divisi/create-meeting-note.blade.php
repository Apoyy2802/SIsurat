@extends('layouts.app')

@section('title', 'Buat Notulensi')

@section('styles')
<link rel="stylesheet" href="{{ asset('css/create-meeting-note.css') }}">
@endsection

@section('sidebar')
    <div class="nav-item">
        <a href="{{ route('admin-divisi.dashboard') }}" class="nav-link">
            <i class="bi bi-grid-fill"></i>
            Dashboard
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.create') }}" class="nav-link">
            <i class="bi bi-file-earmark-plus"></i>
            Buat Surat
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.masuk') }}" class="nav-link">
            <i class="bi bi-inbox"></i>
            Surat Masuk
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.surat.keluar') }}" class="nav-link">
            <i class="bi bi-send"></i>
            Surat Keluar
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.pengajuan') }}" class="nav-link">
            <i class="bi bi-file-earmark-check"></i>
            Pengajuan Surat
        </a>
    </div>
    <div class="nav-item">
        <a href="{{ route('admin-divisi.notulensi.create') }}" class="nav-link active">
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
<div class="create-meeting-note-container">
    <div class="page-header">
        <h1 class="page-title">Buat Notulensi</h1>
        <nav class="breadcrumb">
            <a href="{{ route('admin-divisi.dashboard') }}" class="breadcrumb-link">Notulensi</a>
            <span class="breadcrumb-separator">></span>
            <span class="breadcrumb-current">Buat Notulensi</span>
        </nav>
    </div>

    <div class="form-card">
        <div class="form-header">
            <h2 class="form-title">Form Buat Notulensi</h2>
        </div>

        <form action="{{ route('admin-divisi.notulensi.store') }}" method="POST" class="meeting-form">
            @csrf

            <div class="form-grid">
                <!-- Judul Rapat -->
                <div class="form-group">
                    <label for="title" class="form-label">Judul Rapat</label>
                    <input 
                        type="text" 
                        name="title" 
                        id="title" 
                        class="form-input @error('title') is-invalid @enderror" 
                        placeholder="Masukkan judul rapat"
                        value="{{ old('title') }}"
                        required
                    >
                    @error('title')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Divisi -->
                <div class="form-group">
                    <label for="division" class="form-label">Divisi</label>
                    <select name="division" id="division" class="form-select" disabled>
                        <option value="" selected>{{ auth()->user()->division->name }}</option>
                    </select>
                </div>

                <!-- Tanggal Rapat -->
                <div class="form-group">
                    <label for="meeting_date" class="form-label">Tanggal Rapat</label>
                    <input 
                        type="date" 
                        name="meeting_date" 
                        id="meeting_date" 
                        class="form-input @error('meeting_date') is-invalid @enderror"
                        value="{{ old('meeting_date', date('Y-m-d')) }}"
                        required
                    >
                    @error('meeting_date')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Peserta Rapat -->
                <div class="form-group">
                    <label for="attendees" class="form-label">Peserta Rapat</label>
                    <input 
                        type="text" 
                        name="attendees" 
                        id="attendees" 
                        class="form-input @error('attendees') is-invalid @enderror" 
                        placeholder="Masukkan peserta rapat"
                        value="{{ old('attendees') }}"
                        required
                    >
                    @error('attendees')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- Agenda Rapat -->
            <div class="form-group full-width">
                <label for="agenda" class="form-label">Agenda Rapat</label>
                <textarea 
                    name="agenda" 
                    id="agenda" 
                    class="form-textarea @error('agenda') is-invalid @enderror"
                    rows="6"
                    placeholder="Tuliskan agenda rapat..."
                    required
                >{{ old('agenda') }}</textarea>
                @error('agenda')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <!-- Form Actions -->
            <div class="form-actions">
                <a href="{{ route('admin-divisi.dashboard') }}" class="btn btn-cancel">Batal</a>
                <button type="submit" name="action" value="draft" class="btn btn-draft">Simpan Draft</button>
                <button type="submit" name="action" value="submit" class="btn btn-submit">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
