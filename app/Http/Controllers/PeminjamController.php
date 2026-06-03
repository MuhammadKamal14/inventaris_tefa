<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamController extends Controller
{
    // Semua orang (admin & petugas) bisa lihat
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

    public function show(Peminjam $peminjam)
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam() && $user->peminjam_id !== $peminjam->id) {
            abort(403);
        }

        $peminjam->load('peminjamans.barang');
        return view('peminjam.show', compact('peminjam'));
    }

    // Method di bawah ini dilindungi middleware 'admin.only' di routes

    public function create()
    {
        if (Auth::user() instanceof \App\Models\User && Auth::user()->role === 'peminjam') {
            abort(403);
        }

        return view('peminjam.form');
    }

    public function store(Request $request)
    {
        if (Auth::user() instanceof \App\Models\User && Auth::user()->role === 'peminjam') {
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

    public function edit(Peminjam $peminjam)
    {
        if (Auth::user() instanceof \App\Models\User && Auth::user()->role === 'peminjam') {
            abort(403);
        }

        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam() && $user->peminjam_id !== $peminjam->id) {
            abort(403);
        }

        return view('peminjam.form', compact('peminjam'));
    }

    public function update(Request $request, Peminjam $peminjam)
    {
        if (Auth::user() instanceof \App\Models\User && Auth::user()->role === 'peminjam') {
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

    public function destroy(Peminjam $peminjam)
    {
        if (Auth::user() instanceof \App\Models\User && Auth::user()->role === 'peminjam') {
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
