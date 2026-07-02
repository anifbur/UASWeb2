<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Relasi One to Many: BarangMasuk -> DetailBarangMasuk
    // Relasi One to Many: Supplier -> BarangMasuk

    public function up(): void
    {
        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi')->unique();
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->date('tanggal_masuk');
            $table->string('no_faktur')->nullable();
            $table->text('keterangan')->nullable();
            $table->decimal('total_harga', 15, 2)->default(0);
            $table->enum('status', ['pending', 'diterima', 'ditolak'])->default('diterima');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_masuks');
    }
};