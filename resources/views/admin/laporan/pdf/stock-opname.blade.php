<!DOCTYPE html>
<html>
<head>
    <title>Laporan Stock Opname</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin-bottom: 5px; text-transform: uppercase; }
        .header p { margin: 0; font-size: 10px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; font-size: 10px; }
        th, td { border: 1px solid #ccc; padding: 6px 4px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer { margin-top: 30px; text-align: right; font-size: 10px; }
        .selisih-0 { background-color: #d4edda; }
        .selisih-positif { background-color: #d1ecf1; }
        .selisih-negatif { background-color: #f8d7da; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN STOCK OPNAME</h2>
        <p>Sistem Informasi Inventaris - Dicetak pada: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    @foreach($data as $so)
    <div style="margin-bottom: 20px; page-break-inside: avoid;">
        <div style="margin-bottom: 8px;">
            <strong>No Opname:</strong> {{ $so->no_opname }} &nbsp;|&nbsp;
            <strong>Tanggal:</strong> {{ $so->tanggal_opname->format('d/m/Y') }} &nbsp;|&nbsp;
            <strong>Petugas:</strong> {{ $so->petugas?->name }} &nbsp;|&nbsp;
            <strong>Status:</strong> {{ ucfirst($so->status) }}
        </div>

        <table>
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th>Kode Barang</th>
                    <th>Nama Barang</th>
                    <th class="text-center">Stok Sistem</th>
                    <th class="text-center">Stok Fisik</th>
                    <th class="text-center">Selisih</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($so->items as $i => $item)
                @php $selisih = $item->stok_fisik - $item->stok_sistem; @endphp
                <tr class="{{ $selisih == 0 ? 'selisih-0' : ($selisih > 0 ? 'selisih-positif' : 'selisih-negatif') }}">
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td><code>{{ $item->barang?->kode_barang }}</code></td>
                    <td>{{ $item->barang?->nama_barang }}</td>
                    <td class="text-center">{{ $item->stok_sistem }}</td>
                    <td class="text-center fw-bold">{{ $item->stok_fisik }}</td>
                    <td class="text-center">{{ $selisih > 0 ? '+' . $selisih : $selisih }}</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada item dalam opname ini</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endforeach

    <div class="footer">
        <p>Dicetak secara otomatis oleh Sistem Inventaris</p>
    </div>
</body>
</html>
