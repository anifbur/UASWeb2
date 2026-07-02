<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Kategori extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'kategoris';

    protected $fillable = [
        'nama_kategori',
        'kode_kategori',
        'deskripsi',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // =====================
    // RELASI
    // =====================

    // One to Many: Kategori -> Barang
    public function barangs()
    {
        return $this->hasMany(Barang::class, 'kategori_id');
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
            $q->where('nama_kategori', 'like', "%{$keyword}%")
              ->orWhere('kode_kategori', 'like', "%{$keyword}%")
              ->orWhere('deskripsi', 'like', "%{$keyword}%");
        });
    }

    // =====================
    // ACCESSOR
    // =====================
    public function getTotalBarangAttribute()
    {
        return $this->barangs()->count();
    }

    public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['kode_kategori', 'nama_kategori', 'is_active'])
        ->logOnlyDirty()
        ->useLogName('kategori');
}
}