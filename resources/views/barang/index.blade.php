@extends('layouts.app')
@section('title', 'Data Barang')
@section('page-title', 'Barang')

@section('content')

<div class="page-header">
    <div>
        <div class="page-header-title">Data Barang</div>
        <div class="page-header-sub">Kelola data barang inventaris lab</div>
    </div>
    @if(!auth()->check() || !auth()->user()->isPeminjam())
    <a href="{{ route('barang.create') }}" class="btn btn-gold">
        <i class="fas fa-plus"></i> Tambah Barang
    </a>
    @endif
</div>

<!-- Search & Filter -->
<form method="GET" action="{{ route('barang.index') }}" style="display:flex;gap:10px;margin-bottom:18px;flex-wrap:wrap;">
    <input type="text" name="search"
           placeholder="Cari nama atau kategori..."
           value="{{ request('search') }}"
           style="max-width:280px;">
    <select name="kondisi" style="width:auto;">
        <option value="">Semua Kondisi</option>
        <option value="baik"      {{ request('kondisi') === 'baik'      ? 'selected' : '' }}>Baik</option>
        <option value="rusak"     {{ request('kondisi') === 'rusak'     ? 'selected' : '' }}>Rusak</option>
        <option value="perbaikan" {{ request('kondisi') === 'perbaikan' ? 'selected' : '' }}>Perbaikan</option>
    </select>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-search"></i> Cari
    </button>
    @if(request()->hasAny(['search','kondisi']))
    <a href="{{ route('barang.index') }}" class="btn btn-outline">Reset</a>
    @endif
</form>

<div class="card">
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama Barang</th>
                    <th>Gambar</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($barangs as $i => $b)
                <tr>
                    <td>{{ $barangs->firstItem() + $i }}</td>
                    <td><strong>{{ $b->nama_barang }}</strong></td>
                    <td>
                        @php $img = $b->gambars->first(); @endphp
                        @if($img && file_exists(public_path('storage/' . $img->path)))
                            <img src="{{ asset('storage/' . $img->path) }}" alt="{{ $b->nama_barang }}"
                                 style="width:44px;height:44px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
                        @else
                            <div style="width:44px;height:44px;border-radius:10px;border:1px dashed var(--border);display:grid;place-items:center;color:var(--text-muted);font-size:12px;">IMG</div>
                        @endif
                    </td>
                    <td>{{ $b->kategori_barang }}</td>
                    <td>
                        {{-- Warna stok: merah jika 0, kuning jika sedikit, hijau jika aman --}}
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <span style="font-weight:600; color:{{ $b->stok == 0 ? 'var(--danger)' : ($b->stok < 3 ? 'var(--gold-dim)' : 'var(--success)') }}">
                                {{ $b->stok }}
                            </span>
                            @if($b->is_low_stock)
                                <span class="badge" style="background:rgba(255, 210, 98, .18); color:var(--gold-dim);">Stok menipis</span>
                            @endif
                        </div>
                    </td>
                    <td>
                        @php
                            $warna = match($b->kondisi_barang) {
                                'baik'      => 'background:rgba(46,125,94,.12);color:#2e7d5e;',
                                'rusak'     => 'background:rgba(217,79,79,.12);color:#d94f4f;',
                                'perbaikan' => 'background:rgba(201,168,76,.15);color:#8a6f35;',
                                default     => '',
                            };
                        @endphp
                        <span class="badge" style="{{ $warna }}">
                            {{ ucfirst($b->kondisi_barang) }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('barang.show', $b) }}" class="btn btn-outline btn-sm" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(!auth()->check() || !auth()->user()->isPeminjam())
                            <a href="{{ route('barang.edit', $b) }}" class="btn btn-primary btn-sm" title="Edit">
                                <i class="fas fa-pencil"></i>
                            </a>
                            <form action="{{ route('barang.destroy', $b) }}" method="POST"
                                  onsubmit="return confirm('Yakin hapus barang ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        <div class="empty-state">
                            <i class="fas fa-box-open"></i>
                            <p>Belum ada data barang</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($barangs->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--border);">
        {{ $barangs->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
