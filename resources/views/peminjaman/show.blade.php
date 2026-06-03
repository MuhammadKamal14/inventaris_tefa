@extends('layouts.app')
@section('title', 'Detail Peminjaman')
@section('page-title', 'Detail Peminjaman')

@section('content')

<div class="page-header">
    <div>
        <div class="page-header-title">Detail Peminjaman</div>
    </div>
    <div style="display:flex;gap:10px;">
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-body">
        <table style="font-size:14px;width:100%;">
            <tbody>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);width:170px;">Peminjam</td>
                    <td style="padding:12px 0;">
                        <strong>{{ $peminjaman->peminjam->nama_peminjam ?? '-' }}</strong><br>
                        <small style="color:var(--text-muted);">
                            {{ $peminjaman->peminjam->kelas ?? '' }}
                            — {{ $peminjaman->peminjam->jurusan ?? '' }}
                        </small>
                    </td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);">Barang</td>
                    <td style="padding:12px 0;">
                        @php $img = $peminjaman->barang?->gambars?->first(); @endphp
                        @if($img && file_exists(public_path('storage/' . $img->path)))
                            <div style="display:flex;align-items:center;gap:10px;">
                                <img src="{{ asset('storage/' . $img->path) }}" alt="{{ $peminjaman->barang->nama_barang ?? 'Barang' }}"
                                     style="width:52px;height:52px;object-fit:cover;border-radius:12px;border:1px solid var(--border);">
                                <div>
                                    <strong>{{ $peminjaman->barang->nama_barang ?? '-' }}</strong><br>
                                    <small style="color:var(--text-muted);">{{ $peminjaman->barang->kategori_barang ?? '' }}</small>
                                </div>
                            </div>
                        @else
                            {{ $peminjaman->barang->nama_barang ?? '-' }}<br>
                            <small style="color:var(--text-muted);">{{ $peminjaman->barang->kategori_barang ?? '' }}</small>
                        @endif
                    </td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);">Jumlah Pinjam</td>
                    <td style="padding:12px 0;">
                        <strong style="font-size:16px;">{{ $peminjaman->jumlah_pinjam }}</strong> unit
                    </td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);">Tanggal Pinjam</td>
                    <td style="padding:12px 0;">
                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d F Y') }}
                    </td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);">Tanggal Kembali</td>
                    <td style="padding:12px 0;">
                        {{ $peminjaman->tanggal_kembali
                            ? \Carbon\Carbon::parse($peminjaman->tanggal_kembali)->format('d F Y')
                            : '-' }}
                    </td>
                </tr>
                <tr>
                    <td style="padding:12px 0;color:var(--text-muted);">Status</td>
                    <td style="padding:12px 0;">
                        <span class="badge badge-{{ $peminjaman->status_peminjaman }}">
                            {{ ucfirst($peminjaman->status_peminjaman) }}
                        </span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
