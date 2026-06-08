<!DOCTYPE html>
<html>
<head>
    <title>Laporan Barang Keluar</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin-bottom: 5px; text-transform: uppercase; }
        .header p { margin: 0; font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN BARANG KELUAR</h2>
        <p>Sistem Informasi Inventaris - Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="text-center">No</th>
                <th>No Transaksi</th>
                <th>Tanggal</th>
                <th>Barang</th>
                <th class="text-center">Jumlah</th>
                <th>Tujuan</th>
                <th>Jenis Keluar</th>
                <th>Petugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($barangs as $i => $bk)
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $bk->no_transaksi }}</td>
                <td>{{ $bk->tanggal_keluar->format('d/m/Y') }}</td>
                <td>{{ $bk->barang?->nama_barang }}</td>
                <td class="text-center">{{ $bk->jumlah }}</td>
                <td>{{ $bk->tujuan }}</td>
                <td>{{ ucfirst($bk->jenis_keluar) }}</td>
                <td>{{ $bk->user?->name }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data barang keluar ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak secara otomatis oleh Sistem Inventaris</p>
    </div>
</body>
</html>
