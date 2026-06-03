<?php

namespace Database\Seeders;

use App\Models\Barang;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_barang' => 'Laptop Asus',        'kategori_barang' => 'Laptop',     'stok' => 10, 'kondisi_barang' => 'baik'],
            ['nama_barang' => 'Mouse Logitech',      'kategori_barang' => 'Aksesoris',  'stok' => 15, 'kondisi_barang' => 'baik'],
            ['nama_barang' => 'Keyboard Mechanical', 'kategori_barang' => 'Aksesoris',  'stok' => 8,  'kondisi_barang' => 'baik'],
        ];

        foreach ($data as $d) {
            Barang::create($d);
        }
    }
}
