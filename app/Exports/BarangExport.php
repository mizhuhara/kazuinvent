<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class BarangExport implements FromCollection, WithHeadings, WithStyles, WithMapping
{
    public function __construct(private Collection $data) {}

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No', 'Kode Barang', 'Nama Barang', 'Kategori', 'Supplier',
            'Lokasi', 'Merk', 'Stok', 'Satuan', 'Kondisi',
            'Harga Beli', 'Stok Minimum', 'Status',
        ];
    }

    public function map($barang): array
    {
        static $no = 0;
        $no++;
        return [
            $no,
            $barang->kode_barang,
            $barang->nama_barang,
            $barang->kategori?->nama_kategori ?? '-',
            $barang->supplier?->nama_supplier ?? '-',
            $barang->lokasi?->nama_lokasi ?? '-',
            $barang->merk ?? '-',
            $barang->stok,
            $barang->satuan,
            $barang->kondisi_label,
            'Rp ' . number_format($barang->harga_beli, 0, ',', '.'),
            $barang->stok_minimum,
            $barang->is_active ? 'Aktif' : 'Nonaktif',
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
