@extends('layouts.app')
@section('title', 'Data Peminjam')
@section('page-title', 'Peminjam')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">Data Peminjam</div>
        <div class="page-header-sub">Daftar siswa peminjam peralatan lab</div>
    </div>
</div>

<div class="card">
    <div style="overflow-x:auto;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Kelas</th>
                    <th>Jurusan</th>
                    <th>No. HP</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjams as $i => $p)
                <tr>
                    <td>{{ $peminjams->firstItem() + $i }}</td>
                    <td><strong>{{ $p->nama_peminjam }}</strong></td>
                    <td>{{ $p->kelas }}</td>
                    <td>{{ $p->jurusan }}</td>
                    <td>{{ $p->no_hp ?? '-' }}</td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('peminjam.show', $p) }}" class="btn btn-outline btn-sm" title="Detail">
                                <i class="fas fa-eye"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:40px;color:var(--text-muted);">
                    Belum ada data peminjam
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($peminjams->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--border);">
        {{ $peminjams->links() }}
    </div>
    @endif
</div>
@endsection
