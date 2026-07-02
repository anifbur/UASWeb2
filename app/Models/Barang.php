<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Barang extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'barangs';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori_id',
        'deskripsi',
        'satuan',
        'stok',
        'stok_minimum',
        'harga_beli',
        'harga_jual',
        'lokasi_rak',
        'foto',
        'is_active',
    ];

    protected $casts = [
        'stok' => 'integer',
        'stok_minimum' => 'integer',
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    // =====================
    // RELASI
    // =====================

    // Many to One: Barang -> Kategori (One to Many dari Kategori)
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Many to Many: Barang <-> Supplier
    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'barang_supplier')
                    ->withPivot('harga_supplier', 'is_preferred')
                    ->withTimestamps();
    }

    // One to Many: Barang -> DetailBarangMasuk
    public function detailBarangMasuks()
    {
        return $this->hasMany(DetailBarangMasuk::class);
    }

    // One to Many: Barang -> DetailBarangKeluar
    public function detailBarangKeluars()
    {
        return $this->hasMany(DetailBarangKeluar::class);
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
            $q->where('nama_barang', 'like', "%{$keyword}%")
              ->orWhere('kode_barang', 'like', "%{$keyword}%")
              ->orWhere('deskripsi', 'like', "%{$keyword}%")
              ->orWhere('lokasi_rak', 'like', "%{$keyword}%")
              ->orWhereHas('kategori', function ($k) use ($keyword) {
                  $k->where('nama_kategori', 'like', "%{$keyword}%");
              });
        });
    }

    public function scopeStokRendah($query)
    {
        return $query->whereRaw('stok <= stok_minimum');
    }

    // =====================
    // ACCESSOR
    // =====================
    public function getStatusStokAttribute(): string
    {
        if ($this->stok <= 0) {
            return 'habis';
        } elseif ($this->stok <= $this->stok_minimum) {
            return 'rendah';
        }
        return 'aman';
    }

    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            return asset('storage/' . $this->foto);
        }
        return asset('images/no-image.png');
    }

   public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['kode_barang', 'nama_barang', 'kategori_id', 'stok', 'stok_minimum', 'harga_beli', 'harga_jual', 'is_active'])
        ->logOnlyDirty()
        ->useLogName('barang');
}
}