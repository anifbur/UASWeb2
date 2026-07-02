<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $query = Kategori::withCount('barangs');

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $kategoris = $query->orderBy('nama_kategori')->paginate(10)->withQueryString();

        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori',
            'kode_kategori' => 'nullable|string|max:20|unique:kategoris,kode_kategori',
            'deskripsi'     => 'nullable|string|max:500',
            'is_active'     => 'boolean',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique'   => 'Nama kategori sudah ada.',
        ]);

        $kode = $request->kode_kategori
            ? strtoupper($request->kode_kategori)
            : 'KAT-' . strtoupper(Str::random(4));

        Kategori::create([
            'nama_kategori' => $request->nama_kategori,
            'kode_kategori' => $kode,
            'deskripsi'     => $request->deskripsi,
            'is_active'     => $request->boolean('is_active', true),
        ]);

        return redirect()->route('kategori.index')
                         ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function show(Kategori $kategori)
    {
        $kategori->loadCount('barangs');
        $barangs = $kategori->barangs()->paginate(10);
        return view('kategori.show', compact('kategori', 'barangs'));
    }

    public function edit(Kategori $kategori)
    {
        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|string|max:100|unique:kategoris,nama_kategori,' . $kategori->id,
            'kode_kategori' => 'required|string|max:20|unique:kategoris,kode_kategori,' . $kategori->id,
            'deskripsi'     => 'nullable|string|max:500',
            'is_active'     => 'boolean',
        ]);

        $kategori->update([
            'nama_kategori' => $request->nama_kategori,
            'kode_kategori' => strtoupper($request->kode_kategori),
            'deskripsi'     => $request->deskripsi,
            'is_active'     => $request->boolean('is_active', true),
        ]);

        return redirect()->route('kategori.index')
                         ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->barangs()->exists()) {
            return back()->with('error', 'Kategori tidak bisa dihapus karena masih memiliki barang.');
        }

        $kategori->delete();
        return redirect()->route('kategori.index')
                         ->with('success', 'Kategori berhasil dihapus.');
    }

    // Toggle status aktif/nonaktif
    public function toggleStatus(Kategori $kategori)
    {
        $kategori->update(['is_active' => !$kategori->is_active]);
        $status = $kategori->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Kategori berhasil {$status}.");
    }
}