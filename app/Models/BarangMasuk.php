<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangMasuk extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'barang_masuks';

    protected $fillable = [
        'no_transaksi',
        'supplier_id',
        'user_id',
        'tanggal_masuk',
        'no_faktur',
        'keterangan',
        'total_harga',
        'status',
    ];

    protected $casts = [
        'tanggal_masuk' => 'date',
        'total_harga' => 'decimal:2',
    ];

    // =====================
    // RELASI
    // =====================

    // Many to One: BarangMasuk -> Supplier (One to Many dari Supplier)
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    // Many to One: BarangMasuk -> User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // One to Many: BarangMasuk -> DetailBarangMasuk
    public function details()
    {
        return $this->hasMany(DetailBarangMasuk::class, 'barang_masuk_id');
    }

    // =====================
    // SCOPES
    // =====================
    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('no_transaksi', 'like', "%{$keyword}%")
              ->orWhere('no_faktur', 'like', "%{$keyword}%")
              ->orWhereHas('supplier', function ($s) use ($keyword) {
                  $s->where('nama_supplier', 'like', "%{$keyword}%");
              });
        });
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_masuk', [$startDate, $endDate]);
    }

    // =====================
    // STATIC METHODS
    // =====================
    public static function generateNoTransaksi(): string
    {
        $prefix = 'BM';
        $date = now()->format('Ymd');
        $lastRecord = self::whereDate('created_at', today())
                          ->orderBy('id', 'desc')
                          ->first();

        if ($lastRecord) {
            $lastNumber = (int) substr($lastRecord->no_transaksi, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "{$prefix}-{$date}-{$newNumber}";
    }

   public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['no_transaksi', 'supplier_id', 'tanggal_masuk', 'total_harga', 'status'])
        ->logOnlyDirty()
        ->useLogName('barang_masuk');
}
}