<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use App\Models\BarangRusak;
use App\Models\StockOpname;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\BarangExport;
use App\Exports\BarangMasukExport;
use App\Exports\BarangKeluarExport;
use App\Exports\PeminjamanExport;
use App\Exports\BarangRusakExport;
use App\Exports\StockOpnameExport;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        return view('admin.laporan.index');
    }

    public function barang(Request $request)
    {
        $query = Barang::with(['kategori', 'supplier', 'lokasi']);
        
        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }
        if ($request->filled('lokasi')) {
            $query->where('lokasi_id', $request->lokasi);
        }

        $this->applyFilters($query, $request, 'created_at');
        $barangs = $query->get();

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.pdf.barang', compact('barangs'))
                ->setPaper('a4', 'landscape');
            return $pdf->download('laporan-barang-' . now()->format('Ymd') . '.pdf');
        }

        if ($request->format === 'excel') {
            return Excel::download(new BarangExport($barangs), 'laporan-barang-' . now()->format('Ymd') . '.xlsx');
        }

        return view('admin.laporan.barang', compact('barangs', 'request'));
    }

    public function barangMasuk(Request $request)
    {
        $query = BarangMasuk::with(['barang', 'supplier', 'user']);
        $this->applyFilters($query, $request, 'tanggal_masuk');
        $data = $query->get();

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.pdf.barang-masuk', compact('data'))
                ->setPaper('a4', 'landscape');
            return $pdf->download('laporan-barang-masuk-' . now()->format('Ymd') . '.pdf');
        }

        if ($request->format === 'excel') {
            return Excel::download(new BarangMasukExport($data), 'laporan-barang-masuk.xlsx');
        }

        return view('admin.laporan.barang-masuk', compact('data', 'request'));
    }

    public function barangKeluar(Request $request)
    {
        $query = BarangKeluar::with(['barang', 'user']);
        $this->applyFilters($query, $request, 'tanggal_keluar');
        $data = $query->get();

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.pdf.barang-keluar', compact('data'))
                ->setPaper('a4', 'landscape');
            return $pdf->download('laporan-barang-keluar-' . now()->format('Ymd') . '.pdf');
        }

        if ($request->format === 'excel') {
            return Excel::download(new BarangKeluarExport($data), 'laporan-barang-keluar.xlsx');
        }

        return view('admin.laporan.barang-keluar', compact('data', 'request'));
    }

    public function peminjaman(Request $request)
    {
        $query = Peminjaman::with(['peminjam', 'items.barang', 'approvedBy']);
        $this->applyFilters($query, $request, 'created_at');
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $data = $query->get();

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.pdf.peminjaman', compact('data'))
                ->setPaper('a4', 'landscape');
            return $pdf->download('laporan-peminjaman-' . now()->format('Ymd') . '.pdf');
        }

        if ($request->format === 'excel') {
            return Excel::download(new PeminjamanExport($data), 'laporan-peminjaman-' . now()->format('Ymd') . '.xlsx');
        }

        return view('admin.laporan.peminjaman', compact('data', 'request'));
    }

    public function barangRusak(Request $request)
    {
        $query = BarangRusak::with(['barang', 'pelapor']);
        $this->applyFilters($query, $request, 'tanggal_laporan');
        $data = $query->get();

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.pdf.barang-rusak', compact('data'))
                ->setPaper('a4', 'landscape');
            return $pdf->download('laporan-barang-rusak-' . now()->format('Ymd') . '.pdf');
        }

        if ($request->format === 'excel') {
            return Excel::download(new BarangRusakExport($data), 'laporan-barang-rusak-' . now()->format('Ymd') . '.xlsx');
        }

        return view('admin.laporan.barang-rusak', compact('data', 'request'));
    }

    public function stockOpname(Request $request)
    {
        $query = StockOpname::with(['petugas', 'items.barang']);
        $this->applyFilters($query, $request, 'tanggal_opname');
        $data = $query->latest()->get();

        // Flatten items for export
        $items = $data->flatMap(function ($so) {
            return $so->items->map(function ($item) use ($so) {
                $item->stockOpname = $so;
                return $item;
            });
        });

        if ($request->format === 'pdf') {
            $pdf = Pdf::loadView('admin.laporan.pdf.stock-opname', compact('data'))
                ->setPaper('a4', 'landscape');
            return $pdf->download('laporan-stock-opname-' . now()->format('Ymd') . '.pdf');
        }

        if ($request->format === 'excel') {
            return Excel::download(new StockOpnameExport($items), 'laporan-stock-opname-' . now()->format('Ymd') . '.xlsx');
        }

        return view('admin.laporan.stock-opname', compact('data', 'request'));
    }

    public function auditLog(Request $request)
    {
        $query = \App\Models\AuditLog::with('user');
        $this->applyFilters($query, $request, 'created_at');

        if ($request->filled('event')) {
            $query->where('event', $request->event);
        }

        // Clone query for stats before pagination
        $statsQuery = clone $query;
        $stats = $statsQuery->selectRaw('event, count(*) as total')
            ->groupBy('event')
            ->pluck('total', 'event');

        $data = $query->latest()->paginate(30);

        return view('admin.laporan.audit-log', compact('data', 'stats'));
    }

    private function applyFilters($query, Request $request, string $dateColumn): void
    {
        if ($request->filled('tanggal_dari')) {
            $query->whereDate($dateColumn, '>=', $request->tanggal_dari);
        }
        if ($request->filled('tanggal_sampai')) {
            $query->whereDate($dateColumn, '<=', $request->tanggal_sampai);
        }
        if ($request->filled('periode')) {
            switch ($request->periode) {
                case 'hari_ini':
                    $query->whereDate($dateColumn, today());
                    break;
                case 'minggu_ini':
                    $query->whereBetween($dateColumn, [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'bulan_ini':
                    $query->whereMonth($dateColumn, now()->month)->whereYear($dateColumn, now()->year);
                    break;
                case 'tahun_ini':
                    $query->whereYear($dateColumn, now()->year);
                    break;
            }
        }
    }
}
