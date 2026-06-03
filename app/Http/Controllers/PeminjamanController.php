<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Peminjam;
use App\Models\Barang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    public function index(Request $request) // untuk menampilkan daftar peminjaman, dengan filter dan pencarian, serta pembatasan data untuk role peminjam
    {
        $query = Peminjaman::with(['peminjam', 'barang'])->latest();

        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam()) {
            $query->where('peminjam_id', $user->peminjam_id);
        }

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->whereHas('peminjam', fn($q) => $q->where('nama_peminjam', 'like', "%$s%"))
                  ->orWhereHas('barang', fn($q) => $q->where('nama_barang', 'like', "%$s%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status_peminjaman', $request->status);
        }

        $peminjamans = $query->paginate(10);
        return view('peminjaman.index', compact('peminjamans'));
    }

    public function create() // Form buat peminjaman baru, dengan dropdown peminjam dan barang yang stoknya > 0, serta pembatasan data untuk role peminjam
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam()) {
            $peminjams = Peminjam::where('id', $user->peminjam_id)->get();
        } else {
            $peminjams = Peminjam::orderBy('nama_peminjam')->get();
        }

        // Hanya barang yang stoknya > 0 yang bisa dipinjam
        $barangs   = Barang::where('stok', '>', 0)
                           ->where('kondisi_barang', 'baik')
                           ->orderBy('nama_barang')->get();

        return view('peminjaman.form', compact('peminjams', 'barangs'));
    }

    public function store(Request $request) // Logika stok otomatis saat buat peminjaman baru
    {
        $request->validate([
            'peminjam_id'   => 'required|exists:peminjam,id',
            'barang_id'     => 'required|exists:barang,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam'   => 'required|integer|min:1',
        ]);

        $barang = Barang::findOrFail($request->barang_id);

        // Validasi stok tidak boleh kurang dari jumlah yang dipinjam
        if ($request->jumlah_pinjam > $barang->stok) {
            return back()
                ->withInput()
                ->withErrors(['jumlah_pinjam' => "Stok tidak cukup. Stok tersedia: {$barang->stok}"]);
        }

        // Kurangi stok otomatis
        $barang->decrement('stok', $request->jumlah_pinjam); // decrement() lebih aman dari update manual
        // decrement('stok', N) = stok - N, lebih aman dari update manual

        $user = Auth::user();
        $peminjamId = $user instanceof \App\Models\User && $user->isPeminjam()
            ? $user->peminjam_id
            : $request->peminjam_id;

        Peminjaman::create([
            'peminjam_id'      => $peminjamId,
            'barang_id'        => $request->barang_id,
            'tanggal_pinjam'   => $request->tanggal_pinjam,
            'tanggal_kembali'  => $request->tanggal_kembali,
            'jumlah_pinjam'    => $request->jumlah_pinjam,
            'status_peminjaman'=> 'dipinjam',
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dicatat. Stok berkurang ' . $request->jumlah_pinjam . '.');
    }

    public function show(Peminjaman $peminjaman) // Hanya boleh lihat detail peminjaman sendiri jika role peminjam
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam() && $user->peminjam_id !== $peminjaman->peminjam_id) {
            abort(403);
        }

        $peminjaman->load(['peminjam', 'barang']);
        return view('peminjaman.show', compact('peminjaman'));
    }

    public function edit(Peminjaman $peminjaman) // Hanya boleh edit peminjaman sendiri jika role peminjam
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam() && $user->peminjam_id !== $peminjaman->peminjam_id) {
            abort(403);
        }

        $peminjams = Peminjam::orderBy('nama_peminjam')->get();
        $barangs   = Barang::orderBy('nama_barang')->get();
        return view('peminjaman.form', compact('peminjaman', 'peminjams', 'barangs'));
    }

    public function update(Request $request, Peminjaman $peminjaman) // Logika stok otomatis saat update peminjaman
    {
        $request->validate([
            'peminjam_id'      => 'required|exists:peminjam,id',
            'barang_id'        => 'required|exists:barang,id',
            'tanggal_pinjam'   => 'required|date',
            'tanggal_kembali'  => 'nullable|date|after_or_equal:tanggal_pinjam',
            'jumlah_pinjam'    => 'required|integer|min:1',
            'status_peminjaman'=> 'required|in:dipinjam,dikembalikan',
        ]);

        $barang         = Barang::findOrFail($peminjaman->barang_id);
        $statusLama     = $peminjaman->status_peminjaman;
        $statusBaru     = $request->status_peminjaman;
        $jumlahLama     = $peminjaman->jumlah_pinjam;
        $jumlahBaru     = $request->jumlah_pinjam;

        // === LOGIKA STOK OTOMATIS ===

        // Kasus 1: Status berubah dari dipinjam → dikembalikan
        // Stok dikembalikan sejumlah jumlah lama
        if ($statusLama === 'dipinjam' && $statusBaru === 'dikembalikan') {
            $barang->increment('stok', $jumlahLama);
        }

        // Kasus 2: Status tetap dipinjam, tapi jumlah berubah
        // Hitung selisih dan sesuaikan stok
        elseif ($statusLama === 'dipinjam' && $statusBaru === 'dipinjam') {
            $selisih = $jumlahBaru - $jumlahLama;

            if ($selisih > 0) {
                // Jumlah nambah → kurangi stok
                if ($selisih > $barang->stok) {
                    return back()->withInput()
                        ->withErrors(['jumlah_pinjam' => "Stok tidak cukup. Stok tersedia: {$barang->stok}"]);
                }
                $barang->decrement('stok', $selisih);
            } elseif ($selisih < 0) {
                // Jumlah berkurang → kembalikan selisih ke stok
                $barang->increment('stok', abs($selisih));
            }
        }

        // Kasus 3: Status dikembalikan → dipinjam (jarang, tapi antisipasi)
        // Kurangi stok kembali
        elseif ($statusLama === 'dikembalikan' && $statusBaru === 'dipinjam') {
            if ($jumlahBaru > $barang->stok) {
                return back()->withInput()
                    ->withErrors(['jumlah_pinjam' => "Stok tidak cukup. Stok tersedia: {$barang->stok}"]);
            }
            $barang->decrement('stok', $jumlahBaru);
        }

        $peminjaman->update([
            'peminjam_id'      => $request->peminjam_id,
            'barang_id'        => $request->barang_id,
            'tanggal_pinjam'   => $request->tanggal_pinjam,
            'tanggal_kembali'  => $request->tanggal_kembali,
            'jumlah_pinjam'    => $jumlahBaru,
            'status_peminjaman'=> $statusBaru,
        ]);

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil diperbarui.');
    }

    public function destroy(Peminjaman $peminjaman)
    {
        $user = Auth::user();
        if ($user instanceof \App\Models\User && $user->isPeminjam() && $user->peminjam_id !== $peminjaman->peminjam_id) {
            abort(403);
        }

        // Jika masih dipinjam saat dihapus, kembalikan stok dulu
        if ($peminjaman->status_peminjaman === 'dipinjam') {
            $peminjaman->barang->increment('stok', $peminjaman->jumlah_pinjam);
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus.');
    }
}
