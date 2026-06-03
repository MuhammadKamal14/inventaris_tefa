@extends('layouts.app')
@section('title', isset($peminjaman) ? 'Edit Peminjaman' : 'Tambah Peminjaman')
@section('page-title', isset($peminjaman) ? 'Edit Peminjaman' : 'Tambah Peminjaman')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">{{ isset($peminjaman) ? 'Edit Peminjaman' : 'Catat Peminjaman' }}</div>
    </div>
    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
    </a>
</div>

<div class="card" style="max-width:700px;">
    <div class="card-header"><div class="card-title">Form Peminjaman</div></div>
    <div class="card-body">
        <form action="{{ isset($peminjaman) ? route('peminjaman.update', $peminjaman) : route('peminjaman.store') }}"
              method="POST">
            @csrf
            @if(isset($peminjaman)) @method('PUT') @endif

            <div class="form-grid">
                <div class="form-group">
                    <label>Peminjam <span style="color:red">*</span></label>
                    <select name="peminjam_id" required>
                        <option value="">-- Pilih Peminjam --</option>
                        @foreach($peminjams as $p)
                        <option value="{{ $p->id }}"
                            {{ old('peminjam_id', isset($peminjaman) ? $peminjaman->peminjam_id : '') == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_peminjam }} ({{ $p->kelas }})
                        </option>
                        @endforeach
                    </select>
                    @error('peminjam_id')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>Barang <span style="color:red">*</span></label>
                    <select name="barang_id" id="barang_id" required onchange="tampilStok(this)">
                        <option value="">-- Pilih Barang --</option>
                        @foreach($barangs as $b)
                        @php $img = $b->gambars->first(); @endphp
                        <option value="{{ $b->id }}" data-stok="{{ $b->stok }}" data-image="{{ $img && file_exists(public_path('storage/' . $img->path)) ? asset('storage/' . $img->path) : '' }}"
                            {{ old('barang_id', isset($peminjaman) ? $peminjaman->barang_id : '') == $b->id ? 'selected' : '' }}>
                            {{ $b->nama_barang }} (Stok: {{ $b->stok }})
                        </option>
                        @endforeach
                    </select>
                    @error('barang_id')<span class="form-error">{{ $message }}</span>@enderror
                    <div id="barang-preview" style="display:none;align-items:center;gap:10px;margin-top:8px;">
                        <img id="barang-preview-image" src="" alt="Preview barang" style="width:54px;height:54px;object-fit:cover;border-radius:10px;border:1px solid var(--border);display:none;">
                        <small id="barang-preview-label" style="color:var(--text-muted);"></small>
                    </div>
                    {{-- Info stok yang tampil setelah pilih barang --}}
                    <small id="info-stok" style="color:var(--text-muted);"></small>
                </div>

                <div class="form-group">
                    <label>Jumlah Pinjam <span style="color:red">*</span></label>
                    <input type="number" name="jumlah_pinjam" id="jumlah_pinjam" min="1"
                           value="{{ old('jumlah_pinjam', isset($peminjaman) ? $peminjaman->jumlah_pinjam : 1) }}" required>
                    @error('jumlah_pinjam')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Pinjam <span style="color:red">*</span></label>
                    <input type="date" name="tanggal_pinjam"
                           value="{{ old('tanggal_pinjam', isset($peminjaman) ? $peminjaman->tanggal_pinjam?->format('Y-m-d') : date('Y-m-d')) }}"
                           required>
                    @error('tanggal_pinjam')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label>Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali"
                           value="{{ old('tanggal_kembali', isset($peminjaman) ? $peminjaman->tanggal_kembali?->format('Y-m-d') : '') }}">
                    @error('tanggal_kembali')<span class="form-error">{{ $message }}</span>@enderror
                </div>

                {{-- Kolom status hanya muncul saat edit --}}
                @if(isset($peminjaman))
                <div class="form-group">
                    <label>Status <span style="color:red">*</span></label>
                    <select name="status_peminjaman" required>
                        <option value="dipinjam"     {{ $peminjaman->status_peminjaman === 'dipinjam'     ? 'selected' : '' }}>Dipinjam</option>
                        <option value="dikembalikan" {{ $peminjaman->status_peminjaman === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                    </select>
                    @error('status_peminjaman')<span class="form-error">{{ $message }}</span>@enderror
                </div>
                @endif
            </div>

            <div style="margin-top:24px;display:flex;gap:10px;">
                <button type="submit" class="btn btn-gold">
                    <i class="fas fa-save"></i>
                    {{ isset($peminjaman) ? 'Simpan Perubahan' : 'Catat Peminjaman' }}
                </button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline">Batal</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
// Tampilkan info stok saat barang dipilih
function tampilStok(select) {
    const option = select.options[select.selectedIndex];
    const stok = option?.dataset.stok;
    const image = option?.dataset.image || '';
    const info = document.getElementById('info-stok');
    const input = document.getElementById('jumlah_pinjam');
    const preview = document.getElementById('barang-preview');
    const previewImage = document.getElementById('barang-preview-image');
    const previewLabel = document.getElementById('barang-preview-label');

    if (stok !== undefined) {
        info.textContent = `Stok tersedia: ${stok}`;
        info.style.color = stok > 0 ? 'var(--success)' : 'var(--danger)';
        input.max = stok;

        if (image) {
            preview.style.display = 'flex';
            previewImage.src = image;
            previewImage.style.display = 'block';
            previewLabel.textContent = option.text.split(' (Stok:')[0];
        } else {
            preview.style.display = 'none';
            previewImage.style.display = 'none';
            previewImage.src = '';
            previewLabel.textContent = '';
        }
    } else {
        info.textContent = '';
        input.removeAttribute('max');
        preview.style.display = 'none';
        previewImage.style.display = 'none';
        previewImage.src = '';
        previewLabel.textContent = '';
    }
}

// Jalankan saat halaman load (untuk mode edit)
document.addEventListener('DOMContentLoaded', () => {
    const sel = document.getElementById('barang_id');
    if (sel.value) tampilStok(sel);
});
</script>
@endpush
@endsection
