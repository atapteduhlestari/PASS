<?php
// app/Models/SalesOrder.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class SalesOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_so',
        'tanggal_so',
        'nomor_ref_pelanggan',
        'nomor_kontrak',
        'tanggal_kontrak',
        'syarat_pembayaran',
        'pemesan',
        'npwp',
        'nomor_proyek',
        'nama_proyek',
        'alamat_proyek',

        // FIELD BARU
        'subtotal',
        'diskon',
        'total_setelah_diskon',
        'ppn_persen',
        'ppn',
        'total',

        'nomor_bpb',
        'status',

        // Tambahkan field ini jika belum ada
        'user_create',
        'user_update',
        'partner_id', // Jika ada relasi ke partner
    ];

    protected $casts = [
        'tanggal_so' => 'date',
        'tanggal_kontrak' => 'date',

        'subtotal' => 'decimal:2',
        'diskon' => 'decimal:2',
        'total_setelah_diskon' => 'decimal:2',
        'ppn_persen' => 'decimal:2',
        'ppn' => 'decimal:2',
        'total' => 'decimal:2',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function items()
    {
        return $this->hasMany(SalesOrderItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_create');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'user_update');
    }

    // Relasi ke partner (jika ada)
    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES - FILTER BERDASARKAN ROLE
    |--------------------------------------------------------------------------
    */

    /**
     * Scope untuk membatasi data berdasarkan role partner
     * Partner hanya bisa melihat data yang dia buat atau data partner-nya
     */
    public function scopeByPartner($query)
    {
        $user = Auth::user();

        if ($user && $user->isPartner()) {
            // Asumsi: ada relasi ke partner atau field user_create
            // Sesuaikan dengan struktur database Anda

            // Opsi 1: Jika ada field partner_id di sales_orders
            if (Schema::hasColumn('sales_orders', 'partner_id')) {
                return $query->where('partner_id', $user->partner_id);
            }

            // Opsi 2: Jika menggunakan user_create
            return $query->where('user_create', $user->id);
        }

        return $query;
    }

    /**
     * Scope untuk membatasi data berdasarkan role SBU
     * SBU bisa melihat semua data (read-only)
     */
    public function scopeBySbu($query)
    {
        // SBU bisa melihat semua data, tidak perlu filter
        return $query;
    }

    /**
     * Scope untuk membatasi data berdasarkan role Admin
     * Admin bisa melihat semua data
     */
    public function scopeByAdmin($query)
    {
        // Admin bisa melihat semua data
        return $query;
    }

    /**
     * Scope untuk menerapkan filter berdasarkan role user yang login
     */
    public function scopeApplyRoleFilter($query)
    {
        $user = Auth::user();

        if (!$user) {
            return $query;
        }

        switch ($user->role) {
            case 'ROLE_PARTNER':
                return $query->byPartner();
            case 'ROLE_SBU':
                return $query->bySbu();
            case 'ROLE_ADMIN':
                return $query->byAdmin();
            default:
                return $query;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AUTO HANDLE USER CREATE & UPDATE
    |--------------------------------------------------------------------------
    */

    protected static function booted()
    {
        static::creating(function ($model) {
            if (auth()->check()) {
                $model->user_create = auth()->id();

                // Set partner_id jika user adalah partner
                $user = auth()->user();
                if ($user->isPartner() && empty($model->partner_id)) {
                    $model->partner_id = $user->partner_id; // Sesuaikan dengan field di users table
                }
            }
        });

        static::updating(function ($model) {

            if ($model->getOriginal('status') === 'terkirim') {
                throw new \Exception('Sales Order sudah terkirim dan tidak dapat diubah.');
            }

            if (auth()->check()) {
                $model->user_update = auth()->id();
            }
        });

        static::deleting(function ($model) {
            if ($model->status === 'terkirim') {
                throw new \Exception('Sales Order sudah terkirim dan tidak dapat dihapus.');
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | RECALCULATE TOTAL (FINAL VERSION)
    |--------------------------------------------------------------------------
    */

    public function recalculateTotal(): void
    {
        $subtotal = $this->items()->sum('jumlah');

        $diskonHeader = $this->diskon ?? 0;

        $totalSetelahDiskon = $subtotal - $diskonHeader;

        if ($totalSetelahDiskon < 0) {
            $totalSetelahDiskon = 0;
        }

        $ppnPersen = $this->ppn_persen ?? 11;
        $ppn = $totalSetelahDiskon * ($ppnPersen / 100);
        $grandTotal = $totalSetelahDiskon + $ppn;

        $this->subtotal = $subtotal;
        $this->total_setelah_diskon = $totalSetelahDiskon;
        $this->ppn = $ppn;
        $this->total = $grandTotal;

        $this->saveQuietly();
    }
}
