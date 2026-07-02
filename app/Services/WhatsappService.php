<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    protected ?string $token;
    protected ?string $adminNumber;
    protected string $endpoint = 'https://api.fonnte.com/send';

    public function __construct()
    {
        $this->token       = config('services.fonnte.token');
        $this->adminNumber = config('services.fonnte.admin_wa');
    }

    /**
     * Kirim pesan WA ke admin.
     */
    public function sendToAdmin(string $message): bool
    {
        if (empty($this->token) || empty($this->adminNumber)) {
            Log::warning('Fonnte WA: token atau nomor admin belum diset di .env');
            return false;
        }

        try {
            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->post($this->endpoint, [
                'target'  => $this->adminNumber,
                'message' => $message,
            ]);

            if ($response->successful()) {
                Log::info('Fonnte WA terkirim', ['response' => $response->json()]);
                return true;
            }

            Log::error('Fonnte WA gagal', ['response' => $response->body()]);
            return false;

        } catch (\Exception $e) {
            Log::error('Fonnte WA exception: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Notifikasi barang masuk.
     */
    public function notifBarangMasuk($barangMasuk): bool
    {
        $totalItem = $barangMasuk->details->sum('jumlah');

        $message = "📦 *BARANG MASUK*\n\n"
            . "No. Transaksi: *{$barangMasuk->no_transaksi}*\n"
            . "Tanggal: {$barangMasuk->tanggal_masuk->format('d/m/Y')}\n"
            . "Supplier: {$barangMasuk->supplier->nama_supplier}\n"
            . "Total Item: {$totalItem} unit\n"
            . "Total Nilai: Rp " . number_format($barangMasuk->total_harga, 0, ',', '.') . "\n"
            . "Petugas: {$barangMasuk->user->name}\n\n"
            . "_Sistem Inventaris Barang_";

        return $this->sendToAdmin($message);
    }

    /**
     * Notifikasi barang keluar.
     */
    public function notifBarangKeluar($barangKeluar): bool
    {
        $totalItem = $barangKeluar->details->sum('jumlah');

        $message = "📤 *BARANG KELUAR*\n\n"
            . "No. Transaksi: *{$barangKeluar->no_transaksi}*\n"
            . "Tanggal: {$barangKeluar->tanggal_keluar->format('d/m/Y')}\n"
            . "Penerima: " . ($barangKeluar->penerima ?: '-') . "\n"
            . "Departemen: " . ($barangKeluar->departemen ?: '-') . "\n"
            . "Total Item: {$totalItem} unit\n"
            . "Total Nilai: Rp " . number_format($barangKeluar->total_harga, 0, ',', '.') . "\n"
            . "Petugas: {$barangKeluar->user->name}\n\n"
            . "_Sistem Inventaris Barang_";

        return $this->sendToAdmin($message);
    }

    /**
     * Notifikasi stok rendah/habis.
     */
    public function notifStokRendah($barang): bool
    {
        $status = $barang->stok == 0 ? 'HABIS ⛔' : 'RENDAH ⚠️';

        $message = "⚠️ *PERINGATAN STOK*\n\n"
            . "Barang: *{$barang->nama_barang}*\n"
            . "Kode: {$barang->kode_barang}\n"
            . "Stok saat ini: {$barang->stok} {$barang->satuan}\n"
            . "Stok minimum: {$barang->stok_minimum} {$barang->satuan}\n"
            . "Status: {$status}\n\n"
            . "_Segera lakukan restok!_";

        return $this->sendToAdmin($message);
    }
}