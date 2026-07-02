<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Relasi One to Many: BarangKeluar -> DetailBarangKeluar

    public function up(): void
    {
        Schema::create('barang_keluars', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi')->unique();
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->date('tanggal_keluar');
            $table->string('penerima')->nullable();
            $table->string('departemen')->nullable();
            $table->text('keperluan')->nullable();
            $table->text('keterangan')->nullable();
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->enum('status', ['pending', 'disetujui', 'ditolak'])->default('disetujui');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_keluars');
    }
};