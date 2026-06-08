<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BarangMasuk;
use App\Models\Barang;
use App\Models\Supplier;
use App\Models\AuditLog;
use App\Services\BarangService;
use Illuminate\Http\Request;

class BarangMasukController extends Controller
{
    public function __construct(private BarangService $barangService) {}

    public function index(Request $request)
    {
        $query = BarangMasuk::with(['barang', 'supplier', 'user']);

        if ($request->filled('search')) {
            $query->where('no_transaksi', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_masuk', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_masuk', '<=', $request->tanggal_sampai);
        }

        $barangMasuks = $query->latest()->paginate(15)->withQueryString();
        $barangs = Barang::aktif()->get();
        $suppliers = Supplier::where('is_active', true)->get();
        $noTransaksi = $this->barangService->generateNoTransaksi('BMK');

        return view('admin.barang-masuk.index', compact('barangMasuks', 'barangs', 'suppliers', 'noTransaksi'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'no_transaksi'  => 'required|unique:barang_masuks,no_transaksi',
            'barang_id'     => 'required|exists:barangs,id',
            'supplier_id'   => 'nullable|exists:suppliers,id',
            'tanggal_masuk' => 'required|date',
            'jumlah'        => 'required|integer|min:1',
            'harga_satuan'  => 'nullable|numeric|min:0',
            'keterangan'    => 'nullable',
        ]);

        $validated['user_id'] = auth()->id();

        $barangMasuk = $this->barangService->prosesBarangMasuk($validated);

        return redirect()->route('barang-masuk.index')->with('success', "Barang masuk berhasil dicatat. No: {$barangMasuk->no_transaksi}");
    }

    public function show(BarangMasuk $barangMasuk)
    {
        $barangMasuk->load(['barang', 'supplier', 'user']);
        return view('admin.barang-masuk.show', compact('barangMasuk'));
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        // Rollback stok
        $barangMasuk->barang->decrement('stok', $barangMasuk->jumlah);

        AuditLog::record('delete', "Barang masuk dihapus: {$barangMasuk->no_transaksi}", $barangMasuk);
        $barangMasuk->delete();

        return redirect()->route('barang-masuk.index')->with('success', "Transaksi barang masuk berhasil dihapus dan stok disesuaikan.");
    }
}
