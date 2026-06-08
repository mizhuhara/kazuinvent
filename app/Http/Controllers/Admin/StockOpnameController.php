<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockOpname;
use App\Models\StockOpnameItem;
use App\Models\Barang;
use App\Models\AuditLog;
use App\Services\BarangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function __construct(private BarangService $barangService) {}

    public function index(Request $request)
    {
        $query = StockOpname::with('petugas')->withCount('items');

        $stockOpnames = $query->latest()->paginate(15)->withQueryString();
        $noOpname = $this->barangService->generateNoOpname();

        return view('admin.stock-opname.index', compact('stockOpnames', 'noOpname'));
    }

    public function create()
    {
        $barangs = Barang::aktif()->with('kategori')->get();
        $noOpname = $this->barangService->generateNoOpname();
        return view('admin.stock-opname.create', compact('barangs', 'noOpname'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_opname' => 'required|date',
            'catatan'        => 'nullable|max:500',
            'items'          => 'required|array|min:1',
            'items.*.barang_id'   => 'required|exists:barangs,id',
            'items.*.stok_fisik'  => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $stockOpname = StockOpname::create([
                'no_opname'       => $this->barangService->generateNoOpname(),
                'user_id'         => auth()->id(),
                'tanggal_opname'  => $request->tanggal_opname,
                'status'          => 'selesai',
                'catatan'         => $request->catatan,
            ]);

            foreach ($request->items as $item) {
                $barang = Barang::find($item['barang_id']);
                StockOpnameItem::create([
                    'stock_opname_id' => $stockOpname->id,
                    'barang_id'       => $item['barang_id'],
                    'stok_sistem'     => $barang->stok,
                    'stok_fisik'      => $item['stok_fisik'],
                    'keterangan'      => $item['keterangan'] ?? null,
                ]);

                // Update stok sesuai fisik
                $barang->update(['stok' => $item['stok_fisik']]);
            }

            AuditLog::record('create', "Stock opname selesai: {$stockOpname->no_opname}", $stockOpname);
        });

        return redirect()->route('stock-opname.index')->with('success', "Stock opname berhasil diselesaikan.");
    }

    public function show(StockOpname $stockOpname)
    {
        $stockOpname->load(['petugas', 'items.barang']);
        return view('admin.stock-opname.show', compact('stockOpname'));
    }
}
