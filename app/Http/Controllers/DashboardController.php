<?php

namespace App\Http\Controllers;

use App\Exports\BarangExport;
use App\Models\Barang;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class DashboardController extends Controller
{
    private function ensureAdmin(): void
    {
        $user = Auth::user();

        if (! $user instanceof \App\Models\User || ! $user->isAdmin()) {
            abort(403, 'Akses hanya untuk admin.');
        }
    }

    public function index() // Dashboard dengan data ringkasan dan grafik, hanya menampilkan data terkait jika role peminjam
    {
        $user = Auth::user();

        $query = Peminjaman::query();

        if ($user instanceof \App\Models\User && $user->role === 'peminjam') {
            $query->where('peminjam_id', $user->peminjam_id);
        }

        $totalBarang       = $user instanceof \App\Models\User && $user->role === 'peminjam' ? 0 : Barang::count();
        $totalPeminjam     = $user instanceof \App\Models\User && $user->role === 'peminjam' ? 0 : Peminjam::count();
        $totalDipinjam     = (clone $query)->where('status_peminjaman', 'dipinjam')->count();
        $totalDikembalikan = (clone $query)->where('status_peminjaman', 'dikembalikan')->count();
        $lowStockBarangs   = Barang::lowStock()->get();

        $recentPeminjaman = (clone $query)->with(['peminjam', 'barang'])
            ->latest()->take(8)->get();

        return view('dashboard.index', compact(
            'totalBarang', 'totalPeminjam',
            'totalDipinjam', 'totalDikembalikan',
            'lowStockBarangs', 'recentPeminjaman'
        ));
    }

    public function exportExcel() // Hanya admin yang bisa ekspor data barang
    {
        $this->ensureAdmin();

        return Excel::download(new BarangExport(), 'barang-inventaris.xlsx');
    }

    public function exportPdf()
    {
        $this->ensureAdmin();

        $barangs = Barang::select('nama_barang', 'kategori_barang', 'stok', 'kondisi_barang')
            ->latest()
            ->get();

        $pdf = Pdf::loadView('exports.barang-pdf', compact('barangs'))
            ->setPaper('a4', 'portrait');

        return $pdf->download('barang-inventaris.pdf');
    }
}
