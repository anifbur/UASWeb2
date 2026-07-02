<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\DetailBarangMasuk;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\WhatsAppService;

class BarangMasukController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangMasuk::with(['supplier', 'user']);

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->byDateRange($request->tanggal_dari, $request->tanggal_sampai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $barangMasuks = $query->orderBy('tanggal_masuk', 'desc')->paginate(10)->withQueryString();
        $suppliers    = Supplier::active()->orderBy('nama_supplier')->get();

        return view('barang-masuk.index', compact('barangMasuks', 'suppliers'));
    }

    public function create()
{
    $suppliers = Supplier::active()->orderBy('nama_supplier')->get();
    $barangs   = Barang::active()->with('kategori')->orderBy('nama_barang')->get();
    $noTransaksi = BarangMasuk::generateNoTransaksi();

    $barangJson = $barangs->map(fn($b) => [
        'id'         => $b->id,
        'kode'       => $b->kode_barang,
        'nama'       => $b->nama_barang,
        'satuan'     => $b->satuan,
        'stok'       => $b->stok,
        'harga_beli' => $b->harga_beli,
        'kategori'   => $b->kategori->nama_kategori,
    ]);

    return view('barang-masuk.create', compact('suppliers', 'barangs', 'noTransaksi', 'barangJson'));
}

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id'         => 'required|exists:suppliers,id',
            'tanggal_masuk'       => 'required|date|before_or_equal:today',
            'no_faktur'           => 'nullable|string|max:100',
            'keterangan'          => 'nullable|string|max:500',
            'details'             => 'required|array|min:1',
            'details.*.barang_id' => 'required|exists:barangs,id',
            'details.*.jumlah'    => 'required|integer|min:1',
            'details.*.harga_satuan' => 'required|numeric|min:0',
        ], [
            'supplier_id.required'         => 'Supplier wajib dipilih.',
            'tanggal_masuk.required'       => 'Tanggal masuk wajib diisi.',
            'details.required'             => 'Minimal tambahkan 1 barang.',
            'details.*.barang_id.required' => 'Barang wajib dipilih.',
            'details.*.jumlah.min'         => 'Jumlah minimal 1.',
        ]);

        DB::beginTransaction();

        try {
            $totalHarga = 0;
            foreach ($request->details as $detail) {
                $totalHarga += $detail['jumlah'] * $detail['harga_satuan'];
            }

            $barangMasuk = BarangMasuk::create([
                'no_transaksi'  => BarangMasuk::generateNoTransaksi(),
                'supplier_id'   => $request->supplier_id,
                'user_id'       => auth()->id(),
                'tanggal_masuk' => $request->tanggal_masuk,
                'no_faktur'     => $request->no_faktur,
                'keterangan'    => $request->keterangan,
                'total_harga'   => $totalHarga,
                'status'        => 'diterima',
            ]);

            foreach ($request->details as $detail) {
                DetailBarangMasuk::create([
                    'barang_masuk_id' => $barangMasuk->id,
                    'barang_id'       => $detail['barang_id'],
                    'jumlah'          => $detail['jumlah'],
                    'harga_satuan'    => $detail['harga_satuan'],
                    'subtotal'        => $detail['jumlah'] * $detail['harga_satuan'],
                ]);

                // Update stok barang
                Barang::where('id', $detail['barang_id'])
                      ->increment('stok', $detail['jumlah']);
            }

            DB::commit();

            // Kirim notifikasi WhatsApp ke admin
            $barangMasuk->load(['supplier', 'user', 'details']);
            (new WhatsAppService())->notifBarangMasuk($barangMasuk);

            return redirect()->route('barang-masuk.show', $barangMasuk->id)
                             ->with('success', "Barang masuk #{$barangMasuk->no_transaksi} berhasil disimpan.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()
                         ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(BarangMasuk $barangMasuk)
    {
        $barangMasuk->load(['supplier', 'user', 'details.barang.kategori']);
        return view('barang-masuk.show', compact('barangMasuk'));
    }

    public function edit(BarangMasuk $barangMasuk)
    {
        // Hanya bisa edit jika status pending
        if ($barangMasuk->status !== 'pending') {
            return back()->with('error', 'Transaksi yang sudah diproses tidak bisa diedit.');
        }

        $barangMasuk->load('details.barang');
        $suppliers = Supplier::active()->orderBy('nama_supplier')->get();
        $barangs   = Barang::active()->with('kategori')->orderBy('nama_barang')->get();

        return view('barang-masuk.edit', compact('barangMasuk', 'suppliers', 'barangs'));
    }

    public function update(Request $request, BarangMasuk $barangMasuk)
    {
        if ($barangMasuk->status !== 'pending') {
            return back()->with('error', 'Transaksi yang sudah diproses tidak bisa diedit.');
        }

        $request->validate([
            'supplier_id'         => 'required|exists:suppliers,id',
            'tanggal_masuk'       => 'required|date',
            'no_faktur'           => 'nullable|string|max:100',
            'keterangan'          => 'nullable|string|max:500',
            'details'             => 'required|array|min:1',
            'details.*.barang_id' => 'required|exists:barangs,id',
            'details.*.jumlah'    => 'required|integer|min:1',
            'details.*.harga_satuan' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();

        try {
            $totalHarga = 0;
            foreach ($request->details as $detail) {
                $totalHarga += $detail['jumlah'] * $detail['harga_satuan'];
            }

            $barangMasuk->update([
                'supplier_id'   => $request->supplier_id,
                'tanggal_masuk' => $request->tanggal_masuk,
                'no_faktur'     => $request->no_faktur,
                'keterangan'    => $request->keterangan,
                'total_harga'   => $totalHarga,
            ]);

            // Hapus detail lama dan buat ulang
            $barangMasuk->details()->delete();

            foreach ($request->details as $detail) {
                DetailBarangMasuk::create([
                    'barang_masuk_id' => $barangMasuk->id,
                    'barang_id'       => $detail['barang_id'],
                    'jumlah'          => $detail['jumlah'],
                    'harga_satuan'    => $detail['harga_satuan'],
                    'subtotal'        => $detail['jumlah'] * $detail['harga_satuan'],
                ]);
            }

            DB::commit();
            return redirect()->route('barang-masuk.show', $barangMasuk->id)
                             ->with('success', 'Transaksi berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        // Hanya admin yang bisa hapus dan hanya status tertentu
        if (!auth()->user()->isAdmin()) {
            return back()->with('error', 'Hanya admin yang bisa menghapus transaksi.');
        }

        DB::beginTransaction();

        try {
            // Kembalikan stok jika status diterima
            if ($barangMasuk->status === 'diterima') {
                foreach ($barangMasuk->details as $detail) {
                    Barang::where('id', $detail->barang_id)
                          ->decrement('stok', $detail->jumlah);
                }
            }

            $barangMasuk->details()->delete();
            $barangMasuk->delete();

            DB::commit();
            return redirect()->route('barang-masuk.index')
                             ->with('success', 'Transaksi berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}