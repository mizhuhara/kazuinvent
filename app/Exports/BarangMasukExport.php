<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class BarangMasukExport implements FromCollection, WithHeadings, WithStyles, WithMapping
{
    public function __construct(private Collection $data) {}

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return ['No', 'No Transaksi', 'Tanggal', 'Barang', 'Supplier', 'Jumlah', 'Harga Satuan', 'Total', 'Petugas', 'Keterangan'];
    }

    public function map($item): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $item->no_transaksi,
            $item->tanggal_masuk->format('d/m/Y'),
            $item->barang?->nama_barang ?? '-',
            $item->supplier?->nama_supplier ?? '-',
            $item->jumlah,
            'Rp ' . number_format($item->harga_satuan, 0, ',', '.'),
            'Rp ' . number_format($item->total_harga, 0, ',', '.'),
            $item->user?->name ?? '-',
            $item->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF059669']]],
        ];
    }
}
