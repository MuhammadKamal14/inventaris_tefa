<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Gambar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BarangController extends Controller
{
    public function index(Request $request) // untuk menampilkan daftar barang, dengan filter dan pencarian
    {
        $query = Barang::latest();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('nama_barang', 'like', "%$s%")
                  ->orWhere('kategori_barang', 'like', "%$s%");
            });
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi_barang', $request->kondisi);
        }

        $barangs = $query->paginate(10);
        return view('barang.index', compact('barangs'));
    }

    public function create() // Form buat barang baru, hanya boleh diakses oleh admin dan petugas
    {
        return view('barang.form');
    }

    public function store(Request $request) // Logika penyimpanan data barang baru, termasuk upload gambar, hanya boleh diakses oleh admin dan petugas
    {
        $data = $request->validate([
            'nama_barang'     => 'required|string|max:150',
            'kategori_barang' => 'required|string|max:100',
            'gambar'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'stok'            => 'required|integer|min:0',
            'kondisi_barang'  => 'required|in:baik,rusak,perbaikan',
        ]);

        $barang = Barang::create($data);

        if ($request->hasFile('gambar')) {
            $barang->gambars()->create([
                'path' => $request->file('gambar')->store('barang', 'public'),
            ]);
        }

        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Barang $barang) // untuk menampilkan detail barang, termasuk gambar, hanya boleh diakses oleh admin dan petugas, serta role peminjam hanya bisa lihat barang yang pernah dipinjam saja
    {
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang) // Form edit barang, hanya boleh diakses oleh admin dan petugas
    {
        return view('barang.form', compact('barang'));
    }

    public function update(Request $request, Barang $barang) // Logika update data barang, termasuk upload gambar baru dan hapus gambar lama, hanya boleh diakses oleh admin dan petugas
    {
        $data = $request->validate([
            'nama_barang'     => 'required|string|max:150',
            'kategori_barang' => 'required|string|max:100',
            'gambar'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'stok'            => 'required|integer|min:0',
            'kondisi_barang'  => 'required|in:baik,rusak,perbaikan',
        ]);

        $barang->update($data);

        if ($request->hasFile('gambar')) {
            foreach ($barang->gambars as $oldImage) {
                Storage::disk('public')->delete($oldImage->path);
                $oldImage->delete();
            }

            $barang->gambars()->create([
                'path' => $request->file('gambar')->store('barang', 'public'),
            ]);
        }

        return redirect()->route('barang.index')
            ->with('success', 'Data barang berhasil diperbarui.');
    }

    // Logika hapus data barang, hanya boleh diakses oleh admin dan petugas
    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')
            ->with('success', 'Barang berhasil dihapus.');
    }
}
