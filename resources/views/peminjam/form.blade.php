@extends('layouts.app')
@section('title', isset($peminjam) ? 'Edit Peminjam' : 'Tambah Peminjam')
@section('page-title', isset($peminjam) ? 'Edit Peminjam' : 'Tambah Peminjam')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">{{ isset($peminjam) ? 'Edit Peminjam' : 'Tambah Peminjam' }}</div>
    </div>
    <a href="{{ route('peminjam.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-header"><div class="card-title">Form Data Peminjam</div></div>
    <div class="card-body">
        <form action="{{ isset($peminjam) ? route('peminjam.update', $peminjam) : route('peminjam.store') }}"
              method="POST">
            @csrf
            @if(isset($peminjam)) @method('PUT') @endif

            <div class="form-grid">
                <div class="form-group full">
                    <label>Nama Peminjam <span style="color:red">*</span></label>
                    <input type="text" name="nama_peminjam"
                           value="{{ old('nama_peminjam', $peminjam->nama_peminjam ?? '') }}" required>
                    @error('nama_peminjam')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>Kelas <span style="color:red">*</span></label>
                    <input type="text" name="kelas"
                           value="{{ old('kelas', $peminjam->kelas ?? '') }}"
                           placeholder="contoh: XI PPLG 1" required>
                    @error('kelas')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>Jurusan <span style="color:red">*</span></label>
                    <input type="text" name="jurusan"
                           value="{{ old('jurusan', $peminjam->jurusan ?? '') }}"
                           placeholder="contoh: PPLG" required>
                    @error('jurusan')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                <div class="form-group">
                    <label>No. HP</label>
                    <input type="text" name="no_hp"
                           value="{{ old('no_hp', $peminjam->no_hp ?? '') }}"
                           placeholder="08xxxxxxxxxx">
                </div>
            </div>

            <div style="margin-top:24px;display:flex;gap:10px;">
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-save"></i>
                    {{ isset($peminjam) ? 'Simpan Perubahan' : 'Tambah Peminjam' }}
                </button>
                <a href="{{ route('peminjam.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
