<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount('barangs');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_supplier', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        $suppliers = $query->latest()->paginate(15)->withQueryString();
        return view('admin.supplier.index', compact('suppliers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_supplier' => 'required|unique:suppliers,kode_supplier|max:20',
            'nama_supplier' => 'required|max:150',
            'alamat'        => 'nullable',
            'telepon'       => 'nullable|max:20',
            'email'         => 'nullable|email|max:100',
            'pic'           => 'nullable|max:100',
        ]);

        $supplier = Supplier::create($validated);
        AuditLog::record('create', "Supplier baru: {$supplier->nama_supplier}", $supplier);

        return redirect()->route('supplier.index')->with('success', "Supplier {$supplier->nama_supplier} berhasil ditambahkan.");
    }

    public function update(Request $request, Supplier $supplier)
    {
        $validated = $request->validate([
            'kode_supplier' => "required|unique:suppliers,kode_supplier,{$supplier->id}|max:20",
            'nama_supplier' => 'required|max:150',
            'alamat'        => 'nullable',
            'telepon'       => 'nullable|max:20',
            'email'         => 'nullable|email|max:100',
            'pic'           => 'nullable|max:100',
            'is_active'     => 'boolean',
        ]);

        $supplier->update($validated);
        AuditLog::record('update', "Supplier diupdate: {$supplier->nama_supplier}", $supplier);

        return redirect()->route('supplier.index')->with('success', "Supplier berhasil diupdate.");
    }

    public function destroy(Supplier $supplier)
    {
        AuditLog::record('delete', "Supplier dihapus: {$supplier->nama_supplier}", $supplier);
        $supplier->delete();

        return redirect()->route('supplier.index')->with('success', "Supplier berhasil dihapus.");
    }
}
