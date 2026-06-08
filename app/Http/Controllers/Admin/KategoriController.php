<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::withCount('barangs');

        if ($request->filled('search')) {
            $query->where('nama_kategori', 'like', '%' . $request->search . '%');
        }

        $kategoris = $query->latest()->paginate(15)->withQueryString();
        return view('admin.kategori.index', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_kategori' => 'required|unique:kategoris,kode_kategori|max:20',
            'nama_kategori' => 'required|max:100',
            'deskripsi'     => 'nullable',
        ]);

        $kategori = Kategori::create($validated);
        AuditLog::record('create', "Kategori baru: {$kategori->nama_kategori}", $kategori);

        return redirect()->route('kategori.index')->with('success', "Kategori {$kategori->nama_kategori} berhasil ditambahkan.");
    }

    public function update(Request $request, Kategori $kategori)
    {
        $validated = $request->validate([
            'kode_kategori' => "required|unique:kategoris,kode_kategori,{$kategori->id}|max:20",
            'nama_kategori' => 'required|max:100',
            'deskripsi'     => 'nullable',
            'is_active'     => 'boolean',
        ]);

        $kategori->update($validated);
        AuditLog::record('update', "Kategori diupdate: {$kategori->nama_kategori}", $kategori);

        return redirect()->route('kategori.index')->with('success', "Kategori berhasil diupdate.");
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->barangs()->count() > 0) {
            return redirect()->route('kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena masih memiliki barang.');
        }

        AuditLog::record('delete', "Kategori dihapus: {$kategori->nama_kategori}", $kategori);
        $kategori->delete();

        return redirect()->route('kategori.index')->with('success', "Kategori berhasil dihapus.");
    }
}
