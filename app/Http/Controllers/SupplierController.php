<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $query = Supplier::withCount(['barangs', 'barangMasuks']);

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'aktif');
        }

        $suppliers = $query->orderBy('nama_supplier')->paginate(10)->withQueryString();

        return view('supplier.index', compact('suppliers'));
    }

    public function create()
    {
        return view('supplier.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_supplier'  => 'required|string|max:150',
            'kode_supplier'  => 'nullable|string|max:20|unique:suppliers,kode_supplier',
            'email'          => 'nullable|email|unique:suppliers,email',
            'phone'          => 'required|string|max:20',
            'alamat'         => 'nullable|string|max:500',
            'kota'           => 'nullable|string|max:100',
            'kontak_person'  => 'nullable|string|max:100',
            'is_active'      => 'boolean',
        ]);

        $kode = $request->kode_supplier
            ? strtoupper($request->kode_supplier)
            : 'SUP-' . strtoupper(\Illuminate\Support\Str::random(4));

        Supplier::create([
            'nama_supplier' => $request->nama_supplier,
            'kode_supplier' => $kode,
            'email'         => $request->email,
            'phone'         => $request->phone,
            'alamat'        => $request->alamat,
            'kota'          => $request->kota,
            'kontak_person' => $request->kontak_person,
            'is_active'     => $request->boolean('is_active', true),
        ]);

        return redirect()->route('supplier.index')
                         ->with('success', 'Supplier berhasil ditambahkan.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load(['barangs', 'barangMasuks' => function ($q) {
            $q->with('details.barang')->orderBy('tanggal_masuk', 'desc')->limit(10);
        }]);

        return view('supplier.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('supplier.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'nama_supplier'  => 'required|string|max:150',
            'kode_supplier'  => 'required|string|max:20|unique:suppliers,kode_supplier,' . $supplier->id,
            'email'          => 'nullable|email|unique:suppliers,email,' . $supplier->id,
            'phone'          => 'required|string|max:20',
            'alamat'         => 'nullable|string|max:500',
            'kota'           => 'nullable|string|max:100',
            'kontak_person'  => 'nullable|string|max:100',
            'is_active'      => 'boolean',
        ]);

        $supplier->update($request->except('_token', '_method'));

        return redirect()->route('supplier.index')
                         ->with('success', 'Supplier berhasil diperbarui.');
    }

    public function destroy(Supplier $supplier)
    {
        if ($supplier->barangMasuks()->exists()) {
            return back()->with('error', 'Supplier tidak bisa dihapus karena memiliki riwayat transaksi.');
        }

        $supplier->delete();
        return redirect()->route('supplier.index')
                         ->with('success', 'Supplier berhasil dihapus.');
    }

    public function toggleStatus(Supplier $supplier)
    {
        $supplier->update(['is_active' => !$supplier->is_active]);
        $status = $supplier->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Supplier berhasil {$status}.");
    }
}