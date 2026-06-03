@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

<div class="page-header">
    <div>
        <div class="page-header-title">Dashboard</div>
        <div class="page-header-sub">Selamat datang, {{ auth()->user()->name }}
            — <span style="color:var(--gold);font-weight:600;">{{ ucfirst(auth()->user()->role) }}</span>
        </div>
    </div>

    @if(auth()->check() && auth()->user()->isAdmin())
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="{{ route('dashboard.export.excel') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
        <a href="{{ route('dashboard.export.pdf') }}" class="btn btn-outline btn-sm">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
    </div>
    @endif
</div>

@if($lowStockBarangs->isNotEmpty())
<div class="card" style="margin-bottom:18px; border:1px solid rgba(255, 188, 66, 0.35); border-left:4px solid #d6a11a; background:linear-gradient(135deg, rgba(255, 247, 220, 0.95), rgba(255, 245, 214, 0.85)); box-shadow:0 8px 24px rgba(214, 161, 26, 0.12); padding: 16px; border-radius: 12px;">

    <div style="display:flex; align-items:flex-start; gap:12px; margin-bottom:14px;">
        <div style="width:42px; height:42px; border-radius:12px; display:grid; place-items:center; background:rgba(214, 161, 26, 0.14); color:#b57c00; font-size:16px; flex-shrink:0;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div style="flex-grow: 1;">
            <div style="font-size:15px; font-weight:700; color:#8a6400; margin-bottom: 2px;">Stok menipis</div>
            <div style="font-size:13px; color:rgba(0, 0, 0, 0.55); line-height: 1.4;">Barang berikut tersisa kurang dari 3 unit dan perlu segera diisi ulang.</div>
        </div>
    </div>

    <div style="display:grid; gap:8px;">
        @foreach($lowStockBarangs as $barang)
        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; padding:10px 12px; border:1px solid rgba(214, 161, 26, 0.18); border-radius:12px; background:rgba(255,255,255,0.72);">
            <div>
                <div style="font-weight:600; color:var(--text);">{{ $barang->nama_barang }}</div>
                <div style="font-size:12px; color:var(--text-muted);">Tersisa {{ $barang->stok }} unit</div>
            </div>
            <span class="badge" style="background:rgba(214, 161, 26, 0.14); color:#8a6400; border:1px solid rgba(214, 161, 26, 0.22);">Kurang dari 3</span>
        </div>
        @endforeach
    </div>
</div>
@endif

<!-- Stat Cards -->
<div class="stats-grid">
    @if(!(auth()->check() && auth()->user()->role === 'peminjam'))
    <div class="stat-card">
        <div class="stat-icon navy"><i class="fas fa-users"></i></div>
        <div>
            <div class="stat-value">{{ $totalPeminjam }}</div>
            <div class="stat-label">Total Peminjam</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-box"></i></div>
        <div>
            <div class="stat-value">{{ $totalBarang }}</div>
            <div class="stat-label">Total Barang</div>
        </div>
    </div>
    @endif
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-clipboard-list"></i></div>
        <div>
            <div class="stat-value">{{ $totalDipinjam }}</div>
            <div class="stat-label">Sedang Dipinjam</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-clipboard-check"></i></div>
        <div>
            <div class="stat-value">{{ $totalDikembalikan }}</div>
            <div class="stat-label">Dikembalikan</div>
        </div>
    </div>
</div>

<!-- Tabel Peminjaman Terbaru -->
<div class="card">
    <div class="card-header">
        <div class="card-title">Peminjaman Terbaru</div>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline btn-sm">
            Lihat Semua
        </a>
    </div>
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
                </tr>
            </thead>
            <tbody>
                @forelse($recentPeminjaman as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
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
                    <td>{{ $p->tanggal_kembali ? \Carbon\Carbon::parse($p->tanggal_kembali)->format('d M Y') : '-' }}</td>
                    <td>
                        <span class="badge badge-{{ $p->status_peminjaman }}">
                            {{ ucfirst($p->status_peminjaman) }}
                        </span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <p>Belum ada data peminjaman</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
