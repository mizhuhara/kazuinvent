<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class StockOpnameExport implements FromCollection, WithHeadings, WithStyles, WithMapping
{
    public function __construct(private Collection $data) {}

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No', 'No Opname', 'Tanggal', 'Nama Barang', 'Kode Barang',
            'Stok Sistem', 'Stok Fisik', 'Selisih', 'Keterangan', 'Petugas', 'Status',
        ];
    }

    public function map($so): array
    {
        static $no = 0;
        $no++;
        $selisih = $so->stok_fisik - $so->stok_sistem;
        return [
            $no,
            $so->stockOpname?->no_opname ?? '-',
            $so->stockOpname?->tanggal_opname?->format('d/m/Y') ?? '-',
            $so->barang?->nama_barang ?? '-',
            $so->barang?->kode_barang ?? '-',
            $so->stok_sistem,
            $so->stok_fisik,
            $selisih,
            $so->keterangan ?? '-',
            $so->stockOpname?->petugas?->name ?? '-',
            ucfirst($so->stockOpname?->status ?? '-'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF4F46E5']]],
        ];
    }
}
