<?php

namespace App\Exports;

use App\Models\Barang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BarangExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Barang::select('nama_barang', 'kategori_barang', 'stok', 'kondisi_barang')
            ->get()
            ->map(fn ($barang) => [
                'nama_barang' => $barang->nama_barang,
                'kategori_barang' => $barang->kategori_barang,
                'stok' => $barang->stok,
                'kondisi_barang' => ucfirst($barang->kondisi_barang),
            ]);
    }

    public function headings(): array
    {
        return ['Nama Barang', 'Kategori', 'Stok', 'Kondisi'];
    }
}
