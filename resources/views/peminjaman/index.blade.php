@extends('layouts.app')
@section('title', 'Data Peminjaman')
@section('page-title', 'Peminjaman')

@section('content')

<div class="page-header">
    <div>
        <div class="page-header-title">Data Peminjaman</div>
        <div class="page-header-sub">Kelola transaksi peminjaman barang</div>
    </div>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-gold">
        <i class="fas fa-plus"></i> Catat Peminjaman
    </a>
</div>

<!-- Search & Filter -->
<form method="GET" action="{{ route('peminjaman.index') }}"
      style="display:flex;gap:10px;margin-bottom:18px;flex-wrap:wrap;">
    <input type="text" name="search"
           placeholder="Cari nama peminjam atau barang..."
           value="{{ request('search') }}"
           style="max-width:300px;">
    <select name="status" style="width:auto;">
        <option value="">Semua Status</option>
        <option value="dipinjam"     {{ request('status') === 'dipinjam'     ? 'selected' : '' }}>Dipinjam</option>
        <option value="dikembalikan" {{ request('status') === 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
    </select>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-search"></i> Filter
    </button>
    @if(request()->hasAny(['search','status']))
    <a href="{{ route('peminjaman.index') }}" class="btn btn-outline">Reset</a>
    @endif
</form>

<div class="card">
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Peminjam</th>
                    <th>Nama Barang</th>
                    <th>Gambar</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $i => $p)
                <tr>
                    <td>{{ $peminjamans->firstItem() + $i }}</td>
                    <td>
                        <strong>{{ $p->peminjam->nama_peminjam ?? '-' }}</strong><br>
                        <small style="color:var(--text-muted);">{{ $p->peminjam->kelas ?? '' }}</small>
                    </td>
                    <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                    <td>
                        @php $img = $p->barang?->gambars?->first(); @endphp
                        @if($img && file_exists(public_path('storage/' . $img->path)))
                            <img src="{{ asset('storage/' . $img->path) }}" alt="{{ $p->barang->nama_barang ?? 'Barang' }}"
                                 style="width:42px;height:42px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
                        @else
                            <div style="width:42px;height:42px;border-radius:10px;border:1px dashed var(--border);display:grid;place-items:center;color:var(--text-muted);font-size:11px;">IMG</div>
                        @endif
                    </td>
                    <td>{{ $p->jumlah_pinjam }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d M Y') }}</td>
                    <td>
                        {{ $p->tanggal_kembali
                            ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y')
                            : '-' }}
                    </td>
                    <td>
                        <span class="badge badge-{{ $p->status_peminjaman }}">
                            {{ ucfirst($p->status_peminjaman) }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('peminjaman.show', $p) }}"
                               class="btn btn-outline btn-sm" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('peminjaman.edit', $p) }}"
                               class="btn btn-primary btn-sm" title="Edit">
                                <i class="fas fa-pencil"></i>
                            </a>
                            <form action="{{ route('peminjaman.destroy', $p) }}" method="POST"
                                  onsubmit="return confirm('Hapus data peminjaman ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9">
                        <div class="empty-state">
                            <i class="fas fa-clipboard-list"></i>
                            <p>Belum ada data peminjaman</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($peminjamans->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--border);">
        {{ $peminjamans->withQueryString()->links() }}
    </div>
    @endif
</div>

@endsection
