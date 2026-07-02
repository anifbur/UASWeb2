<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\DetailBarangKeluar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\WhatsAppService;

class BarangKeluarController extends Controller
{
    public function index(Request $request)
    {
        $query = BarangKeluar::with(['user']);

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
            $query->byDateRange($request->tanggal_dari, $request->tanggal_sampai);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $barangKeluars = $query->orderBy('tanggal_keluar', 'desc')->paginate(10)->withQueryString();

        return view('barang-keluar.index', compact('barangKeluars'));
    }

    public function create()
{
    $barangs     = Barang::active()->where('stok', '>', 0)->with('kategori')->orderBy('nama_barang')->get();
    $noTransaksi = BarangKeluar::generateNoTransaksi();

    $barangJson = $barangs->map(fn($b) => [
        'id'         => $b->id,
        'kode'       => $b->kode_barang,
        'nama'       => $b->nama_barang,
        'satuan'     => $b->satuan,
        'stok'       => $b->stok,
        'harga_jual' => $b->harga_jual,
        'kategori'   => $b->kategori->nama_kategori,
    ]);

    return view('barang-keluar.create', compact('barangs', 'noTransaksi', 'barangJson'));
}

    public function store(Request $request)
    {
        $request->validate([
            'tanggal_keluar'      => 'required|date|before_or_equal:today',
            'penerima'            => 'nullable|string|max:100',
            'departemen'          => 'nullable|string|max:100',
            'keperluan'           => 'nullable|string|max:500',
            'keterangan'          => 'nullable|string|max:500',
            'details'             => 'required|array|min:1',
            'details.*.barang_id' => 'required|exists:barangs,id',
            'details.*.jumlah'    => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            // Validasi stok cukup untuk setiap barang
            $stokErrors = [];
            $barangMap  = [];

            foreach ($request->details as $index => $detail) {
                $barang = Barang::find($detail['barang_id']);

                // Cek duplikat barang dalam request (jumlah total)
                if (!isset($barangMap[$detail['barang_id']])) {
                    $barangMap[$detail['barang_id']] = 0;
                }
                $barangMap[$detail['barang_id']] += $detail['jumlah'];

                if ($barangMap[$detail['barang_id']] > $barang->stok) {
                    $stokErrors[] = "Stok {$barang->nama_barang} tidak mencukupi. Stok tersedia: {$barang->stok}";
                }
            }

            if (!empty($stokErrors)) {
                return back()->withInput()->withErrors(['stok' => $stokErrors]);
            }

            $totalHarga = 0;
            foreach ($request->details as $detail) {
                $barang = Barang::find($detail['barang_id']);
                $totalHarga += $detail['jumlah'] * $barang->harga_jual;
            }

            $barangKeluar = BarangKeluar::create([
                'no_transaksi'  => BarangKeluar::generateNoTransaksi(),
                'user_id'       => auth()->id(),
                'tanggal_keluar' => $request->tanggal_keluar,
                'penerima'      => $request->penerima,
                'departemen'    => $request->departemen,
                'keperluan'     => $request->keperluan,
                'keterangan'    => $request->keterangan,
                'total_harga'   => $totalHarga,
                'status'        => 'disetujui',
            ]);

            foreach ($request->details as $detail) {
                $barang = Barang::find($detail['barang_id']);

                DetailBarangKeluar::create([
                    'barang_keluar_id' => $barangKeluar->id,
                    'barang_id'        => $detail['barang_id'],
                    'jumlah'           => $detail['jumlah'],
                    'harga_satuan'     => $barang->harga_jual,
                    'subtotal'         => $detail['jumlah'] * $barang->harga_jual,
                ]);

                // Kurangi stok
                $barang->decrement('stok', $detail['jumlah']);
            }

           DB::commit();

            // Kirim notifikasi WhatsApp ke admin
            $barangKeluar->load(['user', 'details.barang']);
            $whatsapp = new WhatsAppService();
            $whatsapp->notifBarangKeluar($barangKeluar);

            // Cek stok rendah setelah barang keluar, kirim alert tambahan
            foreach ($barangKeluar->details as $detail) {
                $barang = $detail->barang->fresh();
                if ($barang->stok <= $barang->stok_minimum) {
                    $whatsapp->notifStokRendah($barang);
                }
            }

            return redirect()->route('barang-keluar.show', $barangKeluar->id)
                             ->with('success', "Barang keluar #{$barangKeluar->no_transaksi} berhasil disimpan.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function show(BarangKeluar $barangKeluar)
    {
        $barangKeluar->load(['user', 'details.barang.kategori']);
        return view('barang-keluar.show', compact('barangKeluar'));
    }

    public function edit(BarangKeluar $barangKeluar)
    {
        if ($barangKeluar->status !== 'pending') {
            return back()->with('error', 'Transaksi yang sudah diproses tidak bisa diedit.');
        }

        $barangKeluar->load('details.barang');
        $barangs = Barang::active()->with('kategori')->orderBy('nama_barang')->get();

        return view('barang-keluar.edit', compact('barangKeluar', 'barangs'));
    }

    public function update(Request $request, BarangKeluar $barangKeluar)
    {
        if ($barangKeluar->status !== 'pending') {
            return back()->with('error', 'Transaksi yang sudah diproses tidak bisa diedit.');
        }

        $request->validate([
            'tanggal_keluar'      => 'required|date',
            'penerima'            => 'nullable|string|max:100',
            'departemen'          => 'nullable|string|max:100',
            'keperluan'           => 'nullable|string|max:500',
            'details'             => 'required|array|min:1',
            'details.*.barang_id' => 'required|exists:barangs,id',
            'details.*.jumlah'    => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            // Kembalikan stok dari detail lama
            foreach ($barangKeluar->details as $oldDetail) {
                Barang::where('id', $oldDetail->barang_id)
                      ->increment('stok', $oldDetail->jumlah);
            }

            // Validasi stok baru
            foreach ($request->details as $detail) {
                $barang = Barang::find($detail['barang_id']);
                if ($detail['jumlah'] > $barang->stok) {
                    DB::rollBack();
                    return back()->withInput()
                                 ->with('error', "Stok {$barang->nama_barang} tidak mencukupi.");
                }
            }

            $totalHarga = 0;
            foreach ($request->details as $detail) {
                $barang = Barang::find($detail['barang_id']);
                $totalHarga += $detail['jumlah'] * $barang->harga_jual;
            }

            $barangKeluar->update([
                'tanggal_keluar' => $request->tanggal_keluar,
                'penerima'       => $request->penerima,
                'departemen'     => $request->departemen,
                'keperluan'      => $request->keperluan,
                'keterangan'     => $request->keterangan,
                'total_harga'    => $totalHarga,
            ]);

            $barangKeluar->details()->delete();

            foreach ($request->details as $detail) {
                $barang = Barang::find($detail['barang_id']);
                DetailBarangKeluar::create([
                    'barang_keluar_id' => $barangKeluar->id,
                    'barang_id'        => $detail['barang_id'],
                    'jumlah'           => $detail['jumlah'],
                    'harga_satuan'     => $barang->harga_jual,
                    'subtotal'         => $detail['jumlah'] * $barang->harga_jual,
                ]);

                $barang->decrement('stok', $detail['jumlah']);
            }

            DB::commit();
            return redirect()->route('barang-keluar.show', $barangKeluar->id)
                             ->with('success', 'Transaksi berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        if (!auth()->user()->isAdmin()) {
            return back()->with('error', 'Hanya admin yang bisa menghapus transaksi.');
        }

        DB::beginTransaction();

        try {
            // Kembalikan stok
            if ($barangKeluar->status === 'disetujui') {
                foreach ($barangKeluar->details as $detail) {
                    Barang::where('id', $detail->barang_id)
                          ->increment('stok', $detail->jumlah);
                }
            }

            $barangKeluar->details()->delete();
            $barangKeluar->delete();

            DB::commit();
            return redirect()->route('barang-keluar.index')
                             ->with('success', 'Transaksi berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}