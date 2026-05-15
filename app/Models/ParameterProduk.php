<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity; 


class ParameterProduk extends Model
{
     use LogsActivity;  // Gunakan trait
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mst_paramater';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'jenis_produk',      // Jenis produk: main, aksesoris, jasa
        'hpp_parameter',     // Nilai HPP dalam persen
        'created_by',
        'updated_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'hpp_paramater' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Boot method untuk handle events
     */
    protected static function boot()
    {
        parent::boot();

        // Saat creating, set created_by jika user login
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->created_by = auth()->user()->name ?? auth()->user()->email;
            }
        });

        // Saat updating, set updated_by jika user login
        static::updating(function ($model) {
            if (auth()->check()) {
                $model->updated_by = auth()->user()->name ?? auth()->user()->email;
            }
        });
    }

    /**
     * Scope untuk mendapatkan parameter aktif (bisa ditambahkan jika ada kolom status)
     */
    public function scopeAktif($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Accessor untuk menampilkan nilai HPP dalam bentuk desimal (0.15 untuk 15%)
     */
    public function getHppDecimalAttribute()
    {
        return $this->hpp_paramater / 100;
    }

    /**
     * Accessor untuk menampilkan nilai HPP dalam bentuk persen dengan simbol %
     */
    public function getHppPersenAttribute()
    {
        return $this->hpp_paramater . '%';
    }

    /**
     * Accessor untuk menampilkan label jenis produk
     */
    public function getJenisProdukLabelAttribute()
    {
        $labels = [
            'main' => 'Main Product',
            'aksesoris' => 'Aksesoris',
            'jasa' => 'Jasa',
        ];
        
        return $labels[$this->jenis_produk] ?? $this->jenis_produk;
    }

    /**
     * Accessor untuk menampilkan badge warna berdasarkan jenis produk
     */
    public function getJenisProdukBadgeAttribute()
    {
        $badges = [
            'main' => 'bg-blue-100 text-blue-800',
            'aksesoris' => 'bg-green-100 text-green-800',
            'jasa' => 'bg-purple-100 text-purple-800',
        ];
        
        return $badges[$this->jenis_produk] ?? 'bg-gray-100 text-gray-800';
    }

    /**
     * Relasi ke user pembuat
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    /**
     * Relasi ke user pengupdate
     */
    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by', 'id');
    }
}