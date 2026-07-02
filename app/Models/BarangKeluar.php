<?php

namespace App\Models;

use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BarangKeluar extends Model
{
    use HasFactory, SoftDeletes, LogsActivity;

    protected $table = 'barang_keluars';

    protected $fillable = [
        'no_transaksi',
        'user_id',
        'tanggal_keluar',
        'penerima',
        'departemen',
        'keperluan',
        'keterangan',
        'total_harga',
        'status',
    ];

    protected $casts = [
        'tanggal_keluar' => 'date',
        'total_harga'    => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(DetailBarangKeluar::class, 'barang_keluar_id');
    }

    public function scopeSearch($query, $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('no_transaksi', 'like', "%{$keyword}%")
              ->orWhere('penerima', 'like', "%{$keyword}%")
              ->orWhere('departemen', 'like', "%{$keyword}%")
              ->orWhere('keperluan', 'like', "%{$keyword}%");
        });
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal_keluar', [$startDate, $endDate]);
    }

    public static function generateNoTransaksi(): string
    {
        $prefix = 'BK';
        $date   = now()->format('Ymd');
        $last   = self::whereDate('created_at', today())
                      ->orderBy('id', 'desc')
                      ->first();

        $newNumber = $last
            ? str_pad((int) substr($last->no_transaksi, -4) + 1, 4, '0', STR_PAD_LEFT)
            : '0001';

        return "{$prefix}-{$date}-{$newNumber}";
    }

   public function getActivitylogOptions(): LogOptions
{
    return LogOptions::defaults()
        ->logOnly(['no_transaksi', 'tanggal_keluar', 'penerima', 'total_harga', 'status'])
        ->logOnlyDirty()
        ->useLogName('barang_keluar');
}
}