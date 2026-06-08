<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class PeminjamanExport implements FromCollection, WithHeadings, WithStyles, WithMapping
{
    public function __construct(private Collection $data) {}

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return ['No', 'No Transaksi', 'Tanggal Pinjam', 'Barang', 'Jumlah', 'Peminjam', 'Status', 'Petugas'];
    }

    public function map($item): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $item->no_transaksi,
            $item->tanggal_pinjam->format('d/m/Y'),
            $item->barang?->nama_barang ?? '-',
            $item->jumlah,
            $item->peminjam,
            $item->status_label ?? ucfirst($item->status),
            $item->user?->name ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF0284C7']]],
        ];
    }
}
