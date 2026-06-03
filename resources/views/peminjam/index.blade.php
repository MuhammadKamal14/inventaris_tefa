@extends('layouts.app')
@section('title', 'Data Peminjam')
@section('page-title', 'Peminjam')

@section('content')
<div class="page-header">
    <div>
        <div class="page-header-title">Data Peminjam</div>
        <div class="page-header-sub">Daftar siswa peminjam peralatan lab</div>
    </div>

    @if(!(auth()->check() && auth()->user()->role === 'peminjam'))
    <a href="{{ route('peminjam.create') }}" class="btn btn-gold">
        <i class="fas fa-plus"></i> Tambah Peminjam
    </a>
    @endif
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
                            <a href="{{ route('peminjam.show', $p) }}" class="btn btn-outline btn-sm">
                                <i class="fas fa-eye"></i>
                            </a>

                            @if(!(auth()->check() && auth()->user()->role === 'peminjam'))
                            <a href="{{ route('peminjam.edit', $p) }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-pencil"></i>
                            </a>
                            <form action="{{ route('peminjam.destroy', $p) }}" method="POST"
                                  onsubmit="return confirm('Hapus peminjam ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endif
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
