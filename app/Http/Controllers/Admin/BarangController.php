<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use App\Models\Lokasi;
use App\Models\AuditLog;
use App\Services\BarangService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BarangController extends Controller
{
    public function __construct(private BarangService $barangService) {}

    public function index(Request $request)
    {
        $query = Barang::with(['kategori', 'supplier', 'lokasi']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%$search%")
                  ->orWhere('nama_barang', 'like', "%$search%")
                  ->orWhere('merk', 'like', "%$search%");
            });
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        if ($request->filled('status')) {
            if ($request->status === 'stok_rendah') {
                $query->stokRendah();
            }
        }

        $barangs = $query->latest()->paginate(15)->withQueryString();
        $kategoris = Kategori::where('is_active', true)->get();
        $suppliers = Supplier::where('is_active', true)->get();
        $lokasis = Lokasi::where('is_active', true)->get();

        return view('admin.barang.index', compact('barangs', 'kategoris', 'suppliers', 'lokasis'));
    }

    public function create()
    {
        $kategoris = Kategori::where('is_active', true)->get();
        $suppliers = Supplier::where('is_active', true)->get();
        $lokasis = Lokasi::where('is_active', true)->get();
        $kode = $this->barangService->generateKode();

        return view('admin.barang.create', compact('kategoris', 'suppliers', 'lokasis', 'kode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang'  => 'required|unique:barangs,kode_barang|max:30',
            'nama_barang'  => 'required|max:255',
            'kategori_id'  => 'required|exists:kategoris,id',
            'supplier_id'  => 'nullable|exists:suppliers,id',
            'lokasi_id'    => 'nullable|exists:lokasis,id',
            'merk'         => 'nullable|max:100',
            'spesifikasi'  => 'nullable',
            'deskripsi'    => 'nullable',
            'harga_beli'   => 'nullable|numeric|min:0',
            'harga_jual'   => 'nullable|numeric|min:0',
            'stok'         => 'required|integer|min:0',
            'stok_minimum' => 'nullable|integer|min:0',
            'kondisi'      => 'required|in:baik,rusak_ringan,rusak_berat',
            'satuan'       => 'required',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $barang = Barang::create($validated);

        // Generate QR & Barcode
        try {
            $barang->update([
                'qr_code' => $this->barangService->generateQrCode($barang),
                'barcode' => $this->barangService->generateBarcode($barang),
            ]);
        } catch (\Exception $e) {
            // Log but don't fail
        }

        AuditLog::record('create', "Barang baru ditambahkan: {$barang->nama_barang} ({$barang->kode_barang})", $barang);

        return redirect()->route('barang.index')->with('success', "Barang {$barang->nama_barang} berhasil ditambahkan.");
    }

    public function show(Barang $barang)
    {
        $barang->load(['kategori', 'supplier', 'lokasi', 'barangMasuks.supplier', 'barangKeluars']);
        return view('admin.barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $kategoris = Kategori::where('is_active', true)->get();
        $suppliers = Supplier::where('is_active', true)->get();
        $lokasis = Lokasi::where('is_active', true)->get();

        return view('admin.barang.edit', compact('barang', 'kategoris', 'suppliers', 'lokasis'));
    }

    public function update(Request $request, Barang $barang)
    {
        $validated = $request->validate([
            'kode_barang'  => "required|unique:barangs,kode_barang,{$barang->id}|max:30",
            'nama_barang'  => 'required|max:255',
            'kategori_id'  => 'required|exists:kategoris,id',
            'supplier_id'  => 'nullable|exists:suppliers,id',
            'lokasi_id'    => 'nullable|exists:lokasis,id',
            'merk'         => 'nullable|max:100',
            'spesifikasi'  => 'nullable',
            'deskripsi'    => 'nullable',
            'harga_beli'   => 'nullable|numeric|min:0',
            'harga_jual'   => 'nullable|numeric|min:0',
            'stok_minimum' => 'nullable|integer|min:0',
            'kondisi'      => 'required|in:baik,rusak_ringan,rusak_berat',
            'satuan'       => 'required',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_active'    => 'boolean',
        ]);

        if ($request->hasFile('foto')) {
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $validated['foto'] = $request->file('foto')->store('barang', 'public');
        }

        $old = $barang->toArray();
        $barang->update($validated);

        AuditLog::record('update', "Barang diupdate: {$barang->nama_barang} ({$barang->kode_barang})", $barang);

        return redirect()->route('barang.index')->with('success', "Barang {$barang->nama_barang} berhasil diupdate.");
    }

    public function destroy(Barang $barang)
    {
        AuditLog::record('delete', "Barang dihapus: {$barang->nama_barang} ({$barang->kode_barang})", $barang);
        $barang->delete();

        return redirect()->route('barang.index')->with('success', "Barang berhasil dihapus.");
    }

    public function restore($id)
    {
        $barang = Barang::withTrashed()->findOrFail($id);
        $barang->restore();

        AuditLog::record('update', "Barang dipulihkan: {$barang->nama_barang}", $barang);

        return redirect()->route('barang.index')->with('success', "Barang berhasil dipulihkan.");
    }

    public function generateQr(Barang $barang)
    {
        $path = $this->barangService->generateQrCode($barang);
        $barang->update(['qr_code' => $path]);

        return response()->json(['success' => true, 'path' => asset('storage/' . $path)]);
    }
}
