<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjam;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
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
}
