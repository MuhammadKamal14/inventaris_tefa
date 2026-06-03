<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Barang Inventaris</title>
    <style>
        body { font-family: Arial, sans-serif; color: #1f2937; font-size: 12px; }
        h2 { margin-bottom: 8px; font-size: 18px; }
        p { margin-top: 0; color: #4b5563; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; font-size: 11px; }
        th { background: #f3f4f6; }
    </style>
</head>
<body>
    <h2>Daftar Barang Inventaris</h2>
    <p>Dicetak dari dashboard admin pada {{ now()->translatedFormat('d F Y') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kondisi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $barang)
            <tr>
                <td>{{ $barang->nama_barang }}</td>
                <td>{{ $barang->kategori_barang }}</td>
                <td>{{ $barang->stok }}</td>
                <td>{{ ucfirst($barang->kondisi_barang) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
