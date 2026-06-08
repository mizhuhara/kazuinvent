<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangKeluar;
use App\Models\Barang;
use App\Models\AuditLog;
use App\Services\BarangService;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    public function __construct(private BarangService $barangService) {}

    public function index(Request $request)
    {
        $query = BarangKeluar::with(['barang', 'user']);

        if ($request->filled('search')) {
            $query->where('no_transaksi', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_keluar', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_keluar', '<=', $request->tanggal_sampai);
        }

        $barangKeluars = $query->latest()->paginate(15)->withQueryString();
        $barangs = Barang::aktif()->where('stok', '>', 0)->get();
        $noTransaksi = $this->barangService->generateNoKeluar();

        return view('admin.barang-keluar.index', compact('barangKeluars', 'barangs', 'noTransaksi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_transaksi'   => 'required|unique:barang_keluars,no_transaksi',
            'barang_id'      => 'required|exists:barangs,id',
            'tanggal_keluar' => 'required|date',
            'jumlah'         => 'required|integer|min:1',
            'tujuan'         => 'required|max:255',
            'jenis_keluar'   => 'required|in:pemakaian,distribusi,hibah,disposal',
            'keterangan'     => 'nullable',
        ]);

        $validated['user_id'] = auth()->id();

        $this->barangService->prosesBarangKeluar($validated);

        return redirect()->route('barang-keluar.index')->with('success', "Barang keluar berhasil dicatat.");
    }

    public function show(BarangKeluar $barangKeluar)
    {
        $barangKeluar->load(['barang', 'user']);
        return view('admin.barang-keluar.show', compact('barangKeluar'));
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        // Rollback stok
        $barangKeluar->barang->increment('stok', $barangKeluar->jumlah);

        AuditLog::record('delete', "Barang keluar dihapus: {$barangKeluar->no_transaksi}", $barangKeluar);
        $barangKeluar->delete();

        return redirect()->route('barang-keluar.index')->with('success', "Transaksi berhasil dihapus.");
    }
}
