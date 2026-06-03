<?php

namespace Database\Seeders;

use App\Models\Peminjam;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class PeminjamSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama_peminjam' => 'Ahmad Fauzan', 'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'no_hp' => '081111111111'],
            ['nama_peminjam' => 'Rizky Pratama','kelas' => 'XI PPLG 2', 'jurusan' => 'PPLG', 'no_hp' => '082222222222'],
            ['nama_peminjam' => 'Dinda Putri',  'kelas' => 'XI PPLG 1', 'jurusan' => 'PPLG', 'no_hp' => '083333333333'],
        ];

        foreach ($data as $d) {
            $peminjam = Peminjam::create($d);

            User::create([
                'name' => $peminjam->nama_peminjam,
                'email' => strtolower(str_replace(' ', '.', $peminjam->nama_peminjam)) . '@tefa.sch.id',
                'password' => Hash::make('password'),
                'role' => 'peminjam',
                'peminjam_id' => $peminjam->id,
            ]);
        }
    }
}
