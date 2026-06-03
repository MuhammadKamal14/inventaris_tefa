<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamController extends Controller
{
    // Semua role bisa melihat daftar peminjam, tetapi hanya admin/petugas yang bisa mengelola data.
    public function index()
    {
        $query = Peminjam::latest();

        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam()) {
            $query->where('id', $user->peminjam_id);
        }

        $peminjams = $query->paginate(10);
        return view('peminjam.index', compact('peminjams'));
    }

    public function show(Peminjam $peminjam) // Hanya boleh lihat detail peminjaman sendiri jika role peminjam
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam() && $user->peminjam_id !== $peminjam->id) {
            abort(403);
        }

        $peminjam->load('peminjamans.barang');
        return view('peminjam.show', compact('peminjam'));
    }

    // CRUD hanya boleh diakses oleh admin dan petugas, bukan role peminjam.

    public function create() // Form buat peminjam baru, hanya boleh diakses oleh admin dan petugas
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam()) {
            abort(403);
        }

        return view('peminjam.form');
    }

    // Logika penyimpanan data peminjam baru
    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam()) {
            abort(403);
        }

        $request->validate([
            'nama_peminjam' => 'required|string|max:100',
            'kelas'         => 'required|string|max:50',
            'jurusan'       => 'required|string|max:100',
            'no_hp'         => 'nullable|string|max:20',
        ]);

        Peminjam::create($request->all());

        return redirect()->route('peminjam.index')
            ->with('success', 'Data peminjam berhasil ditambahkan.');
    }

    // Form edit data peminjam, hanya boleh diakses oleh admin dan petugas, serta hanya bisa edit data sendiri jika role peminjam
    public function edit(Peminjam $peminjam)
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam()) {
            abort(403);
        }

        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam() && $user->peminjam_id !== $peminjam->id) {
            abort(403);
        }

        return view('peminjam.form', compact('peminjam'));
    }

    // Logika update data peminjam, hanya boleh diakses oleh admin dan petugas, serta hanya bisa update data sendiri jika role peminjam
    public function update(Request $request, Peminjam $peminjam)
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam()) {
            abort(403);
        }

        $request->validate([
            'nama_peminjam' => 'required|string|max:100',
            'kelas'         => 'required|string|max:50',
            'jurusan'       => 'required|string|max:100',
            'no_hp'         => 'nullable|string|max:20',
        ]);

        $peminjam->update($request->all());

        return redirect()->route('peminjam.index')
            ->with('success', 'Data peminjam berhasil diperbarui.');
    }

    // Logika hapus data peminjam, hanya boleh diakses oleh admin dan petugas, serta hanya bisa hapus data sendiri jika role peminjam
    public function destroy(Peminjam $peminjam)
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam()) {
            abort(403);
        }

        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam() && $user->peminjam_id !== $peminjam->id) {
            abort(403);
        }

        $peminjam->delete();
        return redirect()->route('peminjam.index')
            ->with('success', 'Data peminjam berhasil dihapus.');
    }
}
