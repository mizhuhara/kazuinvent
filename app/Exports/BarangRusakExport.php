<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class BarangRusakExport implements FromCollection, WithHeadings, WithStyles, WithMapping
{
    public function __construct(private Collection $data) {}

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No', 'No Laporan', 'Nama Barang', 'Kode Barang',
            'Pelapor', 'Tanggal Laporan', 'Jenis Kerusakan',
            'Deskripsi', 'Status Penanganan',
        ];
    }

    public function map($item): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $item->no_laporan,
            $item->barang?->nama_barang ?? '-',
            $item->barang?->kode_barang ?? '-',
            $item->pelapor?->name ?? '-',
            $item->tanggal_laporan?->format('d/m/Y'),
            $item->jenis_kerusakan,
            $item->deskripsi_kerusakan,
            ucfirst($item->status_penanganan),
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
