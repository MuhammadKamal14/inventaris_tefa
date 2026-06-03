@extends('layouts.app')
@section('title', 'Detail Peminjam')
@section('page-title', 'Detail Peminjam')

@section('content')

<div class="page-header">
    <div>
        <div class="page-header-title">Detail Peminjam</div>
    </div>
    <div style="display:flex;gap:10px;">
        @if(auth()->user()->isAdmin())
        <a href="{{ route('peminjam.edit', $peminjam) }}" class="btn btn-gold">
            <i class="fas fa-pencil"></i> Edit
        </a>
        @endif
        <a href="{{ route('peminjam.index') }}" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<!-- Info Peminjam -->
<div class="card" style="max-width:600px;">
    <div class="card-body">
        <table style="font-size:14px;width:100%;">
            <tbody>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);width:160px;">Nama</td>
                    <td style="padding:12px 0;"><strong>{{ $peminjam->nama_peminjam }}</strong></td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);">Kelas</td>
                    <td style="padding:12px 0;">{{ $peminjam->kelas }}</td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);">Jurusan</td>
                    <td style="padding:12px 0;">{{ $peminjam->jurusan }}</td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);">No. HP</td>
                    <td style="padding:12px 0;">{{ $peminjam->no_hp ?? '-' }}</td>
                </tr>
                <tr>
                    <td style="padding:12px 0;color:var(--text-muted);">Terdaftar</td>
                    <td style="padding:12px 0;">{{ $peminjam->created_at->format('d F Y') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Riwayat Peminjaman -->
<div class="card" style="margin-top:22px;">
    <div class="card-header">
        <div class="card-title">Riwayat Peminjaman</div>
    </div>
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Barang</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjam->peminjamans as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>
                        @php $img = $p->barang?->gambars?->first(); @endphp
                        @if($img && file_exists(public_path('storage/' . $img->path)))
                            <div style="display:flex;align-items:center;gap:10px;">
                                <img src="{{ asset('storage/' . $img->path) }}" alt="{{ $p->barang->nama_barang ?? 'Barang' }}"
                                     style="width:42px;height:42px;object-fit:cover;border-radius:10px;border:1px solid var(--border);">
                                <span>{{ $p->barang->nama_barang ?? '-' }}</span>
                            </div>
                        @else
                            {{ $p->barang->nama_barang ?? '-' }}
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
                    <td colspan="6">
                        <div class="empty-state" style="padding:30px;">
                            <p>Belum ada riwayat peminjaman</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
