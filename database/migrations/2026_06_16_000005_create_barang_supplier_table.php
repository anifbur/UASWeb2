<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Relasi Many to Many: Barang <-> Supplier
    // Satu barang bisa dari banyak supplier, satu supplier bisa supply banyak barang

    public function up(): void
    {
        Schema::create('barang_supplier', function (Blueprint $table) {
            $table->id();
            $table->foreignId('barang_id')->constrained('barangs')->onDelete('cascade');
            $table->foreignId('supplier_id')->constrained('suppliers')->onDelete('cascade');
            $table->decimal('harga_supplier', 15, 2)->default(0);
            $table->boolean('is_preferred')->default(false); // supplier utama untuk barang ini
            $table->timestamps();

            $table->unique(['barang_id', 'supplier_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('barang_supplier');
    }
};