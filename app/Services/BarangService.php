<?php

namespace App\Services;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\AuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Picqer\Barcode\BarcodeGeneratorPNG;

class BarangService
{
    /**
     * Generate kode barang otomatis
     */
    public function generateKode(string $prefix = 'BRG'): string
    {
        $lastBarang = Barang::withTrashed()
            ->where('kode_barang', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        if ($lastBarang) {
            $lastNum = (int) substr($lastBarang->kode_barang, strlen($prefix));
            $newNum = $lastNum + 1;
        } else {
            $newNum = 1;
        }

        return $prefix . str_pad($newNum, 5, '0', STR_PAD_LEFT);
    }

    /**
     * Generate QR Code dan simpan ke storage
     */
    public function generateQrCode(Barang $barang): string
    {
        $dir = 'qrcodes';
        $filename = $dir . '/' . $barang->kode_barang . '.svg';

        $path = storage_path('app/public/' . $filename);
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0775, true);
        }

        $content = json_encode([
            'kode' => $barang->kode_barang,
            'nama' => $barang->nama_barang,
        ]);

        QrCode::format('svg')->size(200)->generate($content, $path);

        return $filename;
    }

    /**
     * Generate Barcode dan simpan ke storage
     */
    public function generateBarcode(Barang $barang): string
    {
        $dir = 'barcodes';
        $filename = $dir . '/' . $barang->kode_barang . '.png';

        $path = storage_path('app/public/' . $filename);
        if (!file_exists(dirname($path))) {
            mkdir(dirname($path), 0775, true);
        }

        $generator = new BarcodeGeneratorPNG();
        $barcode = $generator->getBarcode($barang->kode_barang, $generator::TYPE_CODE_128);
        file_put_contents($path, $barcode);

        return $filename;
    }

    /**
     * Proses barang masuk: tambah stok
     */
    public function prosesBarangMasuk(array $data): BarangMasuk
    {
        return DB::transaction(function () use ($data) {
            $data['total_harga'] = $data['jumlah'] * ($data['harga_satuan'] ?? 0);

            $barangMasuk = BarangMasuk::create($data);

            // Update stok
            $barangMasuk->barang->increment('stok', $data['jumlah']);

            AuditLog::record('create', "Barang masuk: {$barangMasuk->no_transaksi} - {$barangMasuk->barang->nama_barang} x{$data['jumlah']}", $barangMasuk);

            return $barangMasuk;
        });
    }

    /**
     * Proses barang keluar: kurangi stok
     */
    public function prosesBarangKeluar(array $data): BarangKeluar
    {
        return DB::transaction(function () use ($data) {
            $barang = Barang::findOrFail($data['barang_id']);

            if ($barang->stok < $data['jumlah']) {
                throw new \Exception("Stok barang {$barang->nama_barang} tidak mencukupi. Stok tersedia: {$barang->stok}");
            }

            $barangKeluar = BarangKeluar::create($data);

            // Update stok
            $barang->decrement('stok', $data['jumlah']);

            AuditLog::record('create', "Barang keluar: {$barangKeluar->no_transaksi} - {$barang->nama_barang} x{$data['jumlah']}", $barangKeluar);

            return $barangKeluar;
        });
    }

    /**
     * Generate nomor transaksi
     */
    public function generateNoTransaksi(string $prefix = 'TRX'): string
    {
        $date = now()->format('Ymd');
        $count = DB::table('barang_masuks')
            ->whereDate('created_at', today())
            ->count() + 1;

        return $prefix . '-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function generateNoKeluar(): string
    {
        $date = now()->format('Ymd');
        $count = DB::table('barang_keluars')
            ->whereDate('created_at', today())
            ->count() + 1;

        return 'BKL-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function generateNoPeminjaman(): string
    {
        $date = now()->format('Ymd');
        $count = DB::table('peminjamans')
            ->whereDate('created_at', today())
            ->count() + 1;

        return 'PMJ-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function generateNoPengembalian(): string
    {
        $date = now()->format('Ymd');
        $count = DB::table('pengembalians')
            ->whereDate('created_at', today())
            ->count() + 1;

        return 'PGB-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function generateNoOpname(): string
    {
        $date = now()->format('Ymd');
        $count = DB::table('stock_opnames')
            ->whereDate('created_at', today())
            ->count() + 1;

        return 'OPN-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function generateNoLaporan(): string
    {
        $date = now()->format('Ymd');
        $count = DB::table('barang_rusaks')
            ->whereDate('created_at', today())
            ->count() + 1;

        return 'RUS-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
