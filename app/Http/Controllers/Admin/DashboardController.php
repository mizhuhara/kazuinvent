<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Peminjaman;
use App\Models\BarangRusak;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Super Admin: Full dashboard dengan semua stats & grafik
        if ($user->hasRole('super-admin')) {
            return $this->superAdminDashboard();
        }

        // Admin Inventaris: Dashboard operasional dengan pending tasks
        if ($user->hasRole('admin-inventaris')) {
            return $this->adminInventarisDashboard();
        }

        // Petugas Gudang: Tugas harian & stock opname
        if ($user->hasRole('petugas-gudang')) {
            return $this->petugasGudangDashboard();
        }

        // Pimpinan: Grafik & ringkasan eksekutif (read-only)
        if ($user->hasRole('pimpinan')) {
            return $this->pimpinanDashboard();
        }

        // User: Status peminjaman saya & barang tersedia
        return $this->userDashboard();
    }

    private function superAdminDashboard()
    {
        $stats = [
            'total_barang' => Barang::count(),
            'total_kategori' => Kategori::count(),
            'total_supplier' => Supplier::count(),
            'total_user' => User::count(),
            'total_masuk_bulan_ini' => BarangMasuk::whereMonth('tanggal_masuk', now()->month)
                ->whereYear('tanggal_masuk', now()->year)->sum('jumlah'),
            'total_keluar_bulan_ini' => BarangKeluar::whereMonth('tanggal_keluar', now()->month)
                ->whereYear('tanggal_keluar', now()->year)->sum('jumlah'),
            'total_dipinjam' => Peminjaman::whereIn('status', ['disetujui', 'dipinjam'])->count(),
            'total_rusak' => BarangRusak::whereIn('status_penanganan', ['dilaporkan', 'diproses'])->count(),
            'stok_rendah' => Barang::stokRendah()->count(),
        ];

        // Chart: barang masuk vs keluar per 7 hari
        $chartLabels = [];
        $chartMasuk = [];
        $chartKeluar = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = $date->format('d M');
            $chartMasuk[] = BarangMasuk::whereDate('tanggal_masuk', $date)->sum('jumlah');
            $chartKeluar[] = BarangKeluar::whereDate('tanggal_keluar', $date)->sum('jumlah');
        }

        $peminjamanStats = Peminjaman::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $kategoriStats = Barang::selectRaw('kategori_id, COUNT(*) as total')
            ->with('kategori:id,nama_kategori')
            ->groupBy('kategori_id')
            ->get();

        $monthlyMasuk = BarangMasuk::selectRaw('MONTH(tanggal_masuk) as bulan, SUM(jumlah) as total')
            ->whereYear('tanggal_masuk', now()->year)
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $monthlyKeluar = BarangKeluar::selectRaw('MONTH(tanggal_keluar) as bulan, SUM(jumlah) as total')
            ->whereYear('tanggal_keluar', now()->year)
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $monthlyMasukData = [];
        $monthlyKeluarData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyMasukData[] = $monthlyMasuk->get($m, 0);
            $monthlyKeluarData[] = $monthlyKeluar->get($m, 0);
        }

        $recentActivities = AuditLog::with('user')->latest()->limit(10)->get();
        $recentPeminjaman = Peminjaman::with(['peminjam', 'items.barang'])->latest()->limit(5)->get();
        $barangStokRendah = Barang::with('kategori')->stokRendah()->aktif()->limit(5)->get();

        return view('admin.dashboard.super-admin', compact(
            'stats', 'chartLabels', 'chartMasuk', 'chartKeluar',
            'peminjamanStats', 'kategoriStats',
            'monthlyMasukData', 'monthlyKeluarData',
            'recentActivities', 'recentPeminjaman', 'barangStokRendah'
        ));
    }

    private function adminInventarisDashboard()
    {
        $stats = [
            'total_barang' => Barang::count(),
            'total_masuk_bulan_ini' => BarangMasuk::whereMonth('tanggal_masuk', now()->month)->whereYear('tanggal_masuk', now()->year)->sum('jumlah'),
            'total_keluar_bulan_ini' => BarangKeluar::whereMonth('tanggal_keluar', now()->month)->whereYear('tanggal_keluar', now()->year)->sum('jumlah'),
            'pending_peminjaman' => Peminjaman::where('status', 'menunggu')->count(),
            'stok_rendah' => Barang::stokRendah()->count(),
        ];

        $pendingPeminjaman = Peminjaman::with(['peminjam', 'items.barang'])->where('status', 'menunggu')->latest()->limit(5)->get();
        $barangStokRendah = Barang::with('kategori')->stokRendah()->aktif()->limit(5)->get();
        $recentActivities = AuditLog::with('user')->latest()->limit(5)->get();

        return view('admin.dashboard.admin-inventaris', compact('stats', 'pendingPeminjaman', 'barangStokRendah', 'recentActivities'));
    }

    private function petugasGudangDashboard()
    {
        $stats = [
            'masuk_hari_ini' => BarangMasuk::whereDate('tanggal_masuk', today())->sum('jumlah'),
            'keluar_hari_ini' => BarangKeluar::whereDate('tanggal_keluar', today())->sum('jumlah'),
            'stok_rendah' => Barang::stokRendah()->count(),
        ];

        $barangStokRendah = Barang::with('kategori')->stokRendah()->aktif()->limit(10)->get();
        $recentMasuk = BarangMasuk::with(['barang', 'user'])->whereDate('tanggal_masuk', today())->latest()->limit(5)->get();
        $recentKeluar = BarangKeluar::with(['barang', 'user'])->whereDate('tanggal_keluar', today())->latest()->limit(5)->get();

        return view('admin.dashboard.petugas-gudang', compact('stats', 'barangStokRendah', 'recentMasuk', 'recentKeluar'));
    }

    private function pimpinanDashboard()
    {
        $stats = [
            'total_barang' => Barang::count(),
            'total_masuk_bulan_ini' => BarangMasuk::whereMonth('tanggal_masuk', now()->month)->whereYear('tanggal_masuk', now()->year)->sum('jumlah'),
            'total_keluar_bulan_ini' => BarangKeluar::whereMonth('tanggal_keluar', now()->month)->whereYear('tanggal_keluar', now()->year)->sum('jumlah'),
            'total_dipinjam' => Peminjaman::whereIn('status', ['disetujui', 'dipinjam'])->count(),
        ];

        $monthlyMasuk = BarangMasuk::selectRaw('MONTH(tanggal_masuk) as bulan, SUM(jumlah) as total')
            ->whereYear('tanggal_masuk', now()->year)->groupBy('bulan')->pluck('total', 'bulan');
        $monthlyKeluar = BarangKeluar::selectRaw('MONTH(tanggal_keluar) as bulan, SUM(jumlah) as total')
            ->whereYear('tanggal_keluar', now()->year)->groupBy('bulan')->pluck('total', 'bulan');

        $monthlyMasukData = [];
        $monthlyKeluarData = [];
        for ($m = 1; $m <= 12; $m++) {
            $monthlyMasukData[] = $monthlyMasuk->get($m, 0);
            $monthlyKeluarData[] = $monthlyKeluar->get($m, 0);
        }

        $kategoriStats = Barang::selectRaw('kategori_id, COUNT(*) as total')
            ->with('kategori:id,nama_kategori')->groupBy('kategori_id')->get();

        return view('admin.dashboard.pimpinan', compact('stats', 'monthlyMasukData', 'monthlyKeluarData', 'kategoriStats'));
    }

    private function userDashboard()
    {
        $userId = auth()->id();
        
        $stats = [
            'total_peminjaman' => Peminjaman::where('user_id', $userId)->count(),
            'sedang_dipinjam' => Peminjaman::where('user_id', $userId)->whereIn('status', ['disetujui', 'dipinjam'])->count(),
            'menunggu_approval' => Peminjaman::where('user_id', $userId)->where('status', 'menunggu')->count(),
            'sudah_dikembalikan' => Peminjaman::where('user_id', $userId)->where('status', 'dikembalikan')->count(),
        ];

        $myPeminjaman = Peminjaman::with(['items.barang'])->where('user_id', $userId)->latest()->limit(10)->get();
        $barangTersedia = Barang::with('kategori')->aktif()->where('stok', '>', 0)->limit(8)->get();

        return view('admin.dashboard.user', compact('stats', 'myPeminjaman', 'barangTersedia'));
    }
}
