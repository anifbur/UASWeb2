<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'suppliers';

    protected $fillable = [
        'nama_supplier',
        'kode_supplier',
        'email',
        'phone',
        'alamat',
        'kota',
        'kontak_person',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // =====================
    // RELASI
    // =====================

    // One to Many: Supplier -> BarangMasuk
    public function barangMasuks()
    {
        return $this->hasMany(BarangMasuk::class);
    }

    // Many to Many: Supplier <-> Barang
    public function barangs()
    {
        return $this->belongsToMany(Barang::class, 'barang_supplier')
                    ->withPivot('harga_supplier', 'is_preferred')
                    ->withTimestamps();
    }

    // =====================
    // SCOPES
    // =====================
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('nama_supplier', 'like', "%{$keyword}%")
              ->orWhere('kode_supplier', 'like', "%{$keyword}%")
              ->orWhere('email', 'like', "%{$keyword}%")
              ->orWhere('phone', 'like', "%{$keyword}%")
              ->orWhere('kota', 'like', "%{$keyword}%");
        });
    }

   public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['kode_supplier', 'nama_supplier', 'phone', 'email', 'is_active'])
        ->logOnlyDirty()
        ->useLogName('supplier');
}
}