<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BarangController extends Controller
{
    public function index(Request $request)
    {
        $query = Barang::with('kategori');

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Filter status stok
        if ($request->filled('stok_status')) {
            match ($request->stok_status) {
                'habis'  => $query->where('stok', 0),
                'rendah' => $query->stokRendah()->where('stok', '>', 0),
                'aman'   => $query->whereRaw('stok > stok_minimum'),
                default  => null,
            };
        }

        // Filter status aktif
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $barangs   = $query->orderBy('nama_barang')->paginate(10)->withQueryString();
        $kategoris = Kategori::active()->orderBy('nama_kategori')->get();

        return view('barang.index', compact('barangs', 'kategoris'));
    }

    public function create()
    {
        $kategoris = Kategori::active()->orderBy('nama_kategori')->get();
        $suppliers = Supplier::active()->orderBy('nama_supplier')->get();
        return view('barang.create', compact('kategoris', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang'   => 'nullable|string|max:50|unique:barangs,kode_barang',
            'nama_barang'   => 'required|string|max:200',
            'kategori_id'   => 'required|exists:kategoris,id',
            'deskripsi'     => 'nullable|string|max:1000',
            'satuan'        => 'required|string|max:50',
            'stok'          => 'required|integer|min:0',
            'stok_minimum'  => 'required|integer|min:0',
            'harga_beli'    => 'required|numeric|min:0',
            'harga_jual'    => 'required|numeric|min:0',
            'lokasi_rak'    => 'nullable|string|max:100',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'supplier_ids'  => 'nullable|array',
            'supplier_ids.*' => 'exists:suppliers,id',
            'is_active'     => 'boolean',
        ]);

        // Upload foto
        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('barang', 'public');
        }

        // Generate kode barang jika tidak diisi
        $kode = $request->kode_barang
            ? strtoupper($request->kode_barang)
            : 'BRG-' . strtoupper(Str::random(6));

        $barang = Barang::create([
            'kode_barang'  => $kode,
            'nama_barang'  => $request->nama_barang,
            'kategori_id'  => $request->kategori_id,
            'deskripsi'    => $request->deskripsi,
            'satuan'       => $request->satuan,
            'stok'         => $request->stok,
            'stok_minimum' => $request->stok_minimum,
            'harga_beli'   => $request->harga_beli,
            'harga_jual'   => $request->harga_jual,
            'lokasi_rak'   => $request->lokasi_rak,
            'foto'         => $fotoPath,
            'is_active'    => $request->boolean('is_active', true),
        ]);

        // Attach suppliers (Many to Many)
        if ($request->filled('supplier_ids')) {
            $barang->suppliers()->sync($request->supplier_ids);
        }

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil ditambahkan.');
    }

    public function show(Barang $barang)
    {
        $barang->load(['kategori', 'suppliers', 'detailBarangMasuks.barangMasuk', 'detailBarangKeluars.barangKeluar']);
        return view('barang.show', compact('barang'));
    }

    public function edit(Barang $barang)
    {
        $barang->load('suppliers');
        $kategoris = Kategori::active()->orderBy('nama_kategori')->get();
        $suppliers = Supplier::active()->orderBy('nama_supplier')->get();
        $selectedSuppliers = $barang->suppliers->pluck('id')->toArray();

        return view('barang.edit', compact('barang', 'kategoris', 'suppliers', 'selectedSuppliers'));
    }

    public function update(Request $request, Barang $barang)
    {
        $request->validate([
            'kode_barang'    => 'required|string|max:50|unique:barangs,kode_barang,' . $barang->id,
            'nama_barang'    => 'required|string|max:200',
            'kategori_id'    => 'required|exists:kategoris,id',
            'deskripsi'      => 'nullable|string|max:1000',
            'satuan'         => 'required|string|max:50',
            'stok_minimum'   => 'required|integer|min:0',
            'harga_beli'     => 'required|numeric|min:0',
            'harga_jual'     => 'required|numeric|min:0',
            'lokasi_rak'     => 'nullable|string|max:100',
            'foto'           => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'supplier_ids'   => 'nullable|array',
            'supplier_ids.*' => 'exists:suppliers,id',
            'is_active'      => 'boolean',
        ]);

        // Upload foto baru jika ada
        $fotoPath = $barang->foto;
        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($barang->foto) {
                Storage::disk('public')->delete($barang->foto);
            }
            $fotoPath = $request->file('foto')->store('barang', 'public');
        }

        $barang->update([
            'kode_barang'  => strtoupper($request->kode_barang),
            'nama_barang'  => $request->nama_barang,
            'kategori_id'  => $request->kategori_id,
            'deskripsi'    => $request->deskripsi,
            'satuan'       => $request->satuan,
            'stok_minimum' => $request->stok_minimum,
            'harga_beli'   => $request->harga_beli,
            'harga_jual'   => $request->harga_jual,
            'lokasi_rak'   => $request->lokasi_rak,
            'foto'         => $fotoPath,
            'is_active'    => $request->boolean('is_active', true),
        ]);

        // Sync suppliers
        $barang->suppliers()->sync($request->supplier_ids ?? []);

        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        if ($barang->detailBarangMasuks()->exists() || $barang->detailBarangKeluars()->exists()) {
            return back()->with('error', 'Barang tidak bisa dihapus karena sudah ada transaksi.');
        }

        if ($barang->foto) {
            Storage::disk('public')->delete($barang->foto);
        }

        $barang->delete();
        return redirect()->route('barang.index')
                         ->with('success', 'Barang berhasil dihapus.');
    }

    public function toggleStatus(Barang $barang)
    {
        $barang->update(['is_active' => !$barang->is_active]);
        $status = $barang->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Barang berhasil {$status}.");
    }
}