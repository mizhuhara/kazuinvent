<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class BarangKeluarExport implements FromCollection, WithHeadings, WithStyles, WithMapping
{
    public function __construct(private Collection $data) {}

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return ['No', 'No Transaksi', 'Tanggal', 'Barang', 'Jumlah', 'Tujuan', 'Jenis', 'Petugas', 'Keterangan'];
    }

    public function map($item): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $item->no_transaksi,
            $item->tanggal_keluar->format('d/m/Y'),
            $item->barang?->nama_barang ?? '-',
            $item->jumlah,
            $item->tujuan,
            ucfirst($item->jenis_keluar),
            $item->user?->name ?? '-',
            $item->keterangan ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FFDC2626']]],
        ];
    }
}
