@extends('layouts.app')
@section('title', 'Detail Barang')
@section('page-title', 'Detail Barang')

@section('content')

<div class="page-header">
    <div>
        <div class="page-header-title">Detail Barang</div>
        <div class="page-header-sub">Informasi lengkap barang</div>
    </div>
    <div style="display:flex;gap:10px;">
        @if(!(auth()->check() && auth()->user()->role === 'peminjam'))
        <a href="{{ route('barang.edit', $barang) }}" class="btn btn-gold">
            <i class="fas fa-pencil"></i> Edit
        </a>
        @endif
        <a href="{{ route('barang.index') }}" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
</div>

<div class="card" style="max-width:600px;">
    <div class="card-body">
        <table style="font-size:14px;width:100%;">
            <tbody>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);width:160px;">Nama Barang</td>
                    <td style="padding:12px 0;">
                        <div style="display:flex;align-items:center;gap:12px;">
                            @php $img = $barang->gambars->first(); @endphp
                            @if($img && file_exists(public_path('storage/' . $img->path)))
                                <img src="{{ asset('storage/' . $img->path) }}" alt="{{ $barang->nama_barang }}"
                                     style="width:56px;height:56px;object-fit:cover;border-radius:12px;border:1px solid var(--border);">
                            @endif
                            <strong>{{ $barang->nama_barang }}</strong>
                        </div>
                    </td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);">Kategori</td>
                    <td style="padding:12px 0;">{{ $barang->kategori_barang }}</td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);">Stok</td>
                    <td style="padding:12px 0;">
                        <span style="font-weight:700;font-size:18px;color:{{ $barang->stok == 0 ? 'var(--danger)' : ($barang->stok <= 3 ? 'var(--gold-dim)' : 'var(--success)') }}">
                            {{ $barang->stok }}
                        </span>
                    </td>
                </tr>
                <tr style="border-bottom:1px solid var(--border);">
                    <td style="padding:12px 0;color:var(--text-muted);">Kondisi</td>
                    <td style="padding:12px 0;">
                        @php
                            $warna = match($barang->kondisi_barang) {
                                'baik'      => 'background:rgba(46,125,94,.12);color:#2e7d5e;',
                                'rusak'     => 'background:rgba(217,79,79,.12);color:#d94f4f;',
                                'perbaikan' => 'background:rgba(201,168,76,.15);color:#8a6f35;',
                                default     => '',
                            };
                        @endphp
                        <span class="badge" style="{{ $warna }}">
                            {{ ucfirst($barang->kondisi_barang) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <td style="padding:12px 0;color:var(--text-muted);">Ditambahkan</td>
                    <td style="padding:12px 0;">{{ $barang->created_at->format('d F Y, H:i') }}</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
