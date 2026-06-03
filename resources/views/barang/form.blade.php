@extends('layouts.app')
@section('title', isset($barang) ? 'Edit Barang' : 'Tambah Barang')
@section('page-title', isset($barang) ? 'Edit Barang' : 'Tambah Barang')

@section('content')

<div class="page-header">
    <div>
        <div class="page-header-title">
            {{ isset($barang) ? 'Edit Barang' : 'Tambah Barang Baru' }}
        </div>
        <div class="page-header-sub">
            {{ isset($barang) ? 'Perbarui data barang' : 'Isi form untuk menambah barang baru' }}
        </div>
    </div>
    <a href="{{ route('barang.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:650px;">
    <div class="card-header">
        <div class="card-title">{{ isset($barang) ? 'Form Edit' : 'Form Barang' }}</div>
    </div>
    <div class="card-body">
        <form action="{{ isset($barang) ? route('barang.update', $barang) : route('barang.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @if(isset($barang)) @method('PUT') @endif

            <div class="form-grid">
                <div class="form-group full">
                    <label>Nama Barang <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="nama_barang"
                           value="{{ old('nama_barang', $barang->nama_barang ?? '') }}"
                           placeholder="Nama barang" required>
                    @error('nama_barang')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Kategori <span style="color:var(--danger)">*</span></label>
                    <input type="text" name="kategori_barang"
                           value="{{ old('kategori_barang', $barang->kategori_barang ?? '') }}"
                           placeholder="contoh: Laptop, Aksesoris" required>
                    @error('kategori_barang')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Stok <span style="color:var(--danger)">*</span></label>
                    <input type="number" name="stok" min="0"
                           value="{{ old('stok', $barang->stok ?? 0) }}" required>
                    @error('stok')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group full">
                    <label>Gambar Barang</label>
                    <input type="file" name="gambar" accept="image/*">
                    @error('gambar')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                    @if(!empty($barang) && $barang->gambars->isNotEmpty())
                        <div style="margin-top:10px;display:flex;align-items:center;gap:10px;">
                            <img src="{{ asset('storage/' . $barang->gambars->first()->path) }}" alt="Gambar barang"
                                 style="width:72px;height:72px;object-fit:cover;border-radius:12px;border:1px solid var(--border);">
                            <span style="color:var(--text-muted);font-size:13px;">Gambar saat ini</span>
                        </div>
                    @endif
                </div>

                <div class="form-group">
                    <label>Kondisi <span style="color:var(--danger)">*</span></label>
                    <select name="kondisi_barang" required>
                        <option value="baik"
                            {{ old('kondisi_barang', $barang->kondisi_barang ?? 'baik') === 'baik' ? 'selected' : '' }}>
                            Baik
                        </option>
                        <option value="rusak"
                            {{ old('kondisi_barang', $barang->kondisi_barang ?? '') === 'rusak' ? 'selected' : '' }}>
                            Rusak
                        </option>
                        <option value="perbaikan"
                            {{ old('kondisi_barang', $barang->kondisi_barang ?? '') === 'perbaikan' ? 'selected' : '' }}>
                            Dalam Perbaikan
                        </option>
                    </select>
                    @error('kondisi_barang')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div style="margin-top:24px;display:flex;gap:10px;">
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-save"></i>
                    {{ isset($barang) ? 'Simpan Perubahan' : 'Tambah Barang' }}
                </button>
                <a href="{{ route('barang.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

@endsection
