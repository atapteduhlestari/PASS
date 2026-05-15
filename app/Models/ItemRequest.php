<?php
// app/Models/ItemRequest.php

namespace App\Models;
use App\Traits\LogsActivity; 

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ItemRequest extends Model
{
    use HasFactory;
      use LogsActivity;  // Gunakan trait

    protected $fillable = [
        'slug',
        'nomor_ir',
        'kode_partner',
        'tanggal_ir',
        'nomor_ref_so',
        'syarat_pembayaran',
        'npwp',
        'sbu_koordinator_id',
        'tanggal_kirim',
        'memo',
        'nomor_proyek',
        'nama_proyek',
        'alamat_proyek',
        'total_sebelum_ppn',
        'ppn_penjualan',
        'total',
        'nomor_kwitansi',
        'status',
        'user_create',
        'user_update',
    ];

    protected $casts = [
        'tanggal_ir' => 'date',
        'tanggal_kirim' => 'date',
        'total_sebelum_ppn' => 'decimal:2',
        'ppn_penjualan' => 'decimal:2',
        'total' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Status constants
    const STATUS_ON_PROCESS = 'on_process';
    const STATUS_TERKIRIM = 'terkirim';
    const STATUS_BATAL = 'batal';

    public static function getStatusList()
    {
        return [
            self::STATUS_ON_PROCESS => 'On Process',
            self::STATUS_TERKIRIM => 'Terkirim',
            self::STATUS_BATAL => 'Batal',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | BOOTED - AUTO GENERATE SLUG & NOMOR IR
    |--------------------------------------------------------------------------
    */
    protected static function booted()
    {
        static::creating(function ($model) {
            // Generate slug random 12 karakter
            $model->slug = Str::random(12);

            // Set tanggal IR
            $model->tanggal_ir = now();

            // Set user_create
            if (auth()->check()) {
                $model->user_create = auth()->id();
                // $model->kode_partner = auth()->user()->partner?->kode_partner;
            }

            // Generate nomor IR jika belum ada
            if (empty($model->nomor_ir)) {
                $model->nomor_ir = self::generateNomorIR($model->kode_partner);
            }
        });

        static::updating(function ($model) {
            // Set user_update
            if (auth()->check()) {
                $model->user_update = auth()->id();
            }
        });

        static::deleting(function ($model) {
            // Cek apakah bisa dihapus
            if ($model->status === self::STATUS_TERKIRIM) {
                throw new \Exception('Item Request sudah terkirim dan tidak dapat dihapus.');
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | GENERATE NOMOR IR
    |--------------------------------------------------------------------------
    */
    public static function generateNomorIR($kodePartner = null)
    {
        try {
            Log::info('generateNomorIR called with kodePartner: ' . ($kodePartner ?? 'null'));

            $prefix = 'IR/ATL';
            $kodeWilayah = '00.00';

            if ($kodePartner) {
                $partner = Partner::where('kode_partner', $kodePartner)->first();
                Log::info('Partner found: ' . ($partner ? 'yes' : 'no'));

                if ($partner && !empty($partner->kabupaten_id)) {
                    $kabupatenId = $partner->kabupaten_id;
                    Log::info('Original kabupaten_id: ' . $kabupatenId);

                    if (strpos($kabupatenId, '-') !== false) {
                        $kabupatenId = explode('-', $kabupatenId)[0];
                        Log::info('After explode: ' . $kabupatenId);
                    }
                    $kodeWilayah = $kabupatenId;
                }
            }

            // Cari nomor urut terakhir
            $lastIR = self::where('nomor_ir', 'like', $prefix . '/' . $kodeWilayah . '/%')
                ->orderBy('id', 'desc')
                ->first();

            if ($lastIR) {
                $lastNumber = intval(substr($lastIR->nomor_ir, -5));
                $newNumber = str_pad($lastNumber + 1, 5, '0', STR_PAD_LEFT);
                Log::info('Last IR found: ' . $lastIR->nomor_ir . ', new number: ' . $newNumber);
            } else {
                $newNumber = '00001';
                Log::info('No last IR found, new number: ' . $newNumber);
            }

            $nomorIR = $prefix . '/' . $kodeWilayah . '/' . $newNumber;
            Log::info('Generated nomor_ir: ' . $nomorIR);

            return $nomorIR;
        } catch (\Exception $e) {
            Log::error('Error in generateNomorIR: ' . $e->getMessage());
            // Return default jika error
            return 'IR/ATL/00.00/' . date('Ymd') . '/' . rand(100, 999);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function salesOrder()
    {
        return $this->belongsTo(SalesOrder::class, 'nomor_ref_so', 'nomor_so');
    }

    public function items()
    {
        return $this->hasMany(ItemRequestItem::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_create');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'user_update');
    }

    public function partner()
    {
        return $this->belongsTo(Partner::class, 'kode_partner', 'kode_partner');
    }

    public function sbuKoordinator()
    {
        return $this->belongsTo(SbuKoordinator::class, 'sbu_koordinator_id');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */
    public function getRouteKeyName()
    {
        return 'slug'; // Untuk route binding dengan slug
    }

    public function getCreatedAtWibAttribute()
    {
        return $this->created_at ? Carbon::parse($this->created_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '-';
    }

    public function getUpdatedAtWibAttribute()
    {
        return $this->updated_at ? Carbon::parse($this->updated_at)->setTimezone('Asia/Jakarta')->format('d/m/Y H:i') : '-';
    }

    public function getTanggalKirimFormattedAttribute()
    {
        return $this->tanggal_kirim ? Carbon::parse($this->tanggal_kirim)->setTimezone('Asia/Jakarta')->format('d/m/Y') : '-';
    }
    public function getNomorKwitansiFormattedAttribute()
    {
        return $this->nomor_kwitansi ?: '-';
    }

    public function getPartnerDataLengkapAttribute()
    {
        if (!$this->partner) {
            return false;
        }
        
        return !empty($this->partner->nama_perusahaan) && !empty($this->partner->no_npwp);
    }
    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */
    /**
     * Scope untuk filter berdasarkan role user
     */
    public function scopeForUser($query, $user)
    {
        if (!$user) {
            return $query;
        }

        // Admin: lihat semua data
        if ($user->isAdmin()) {
            return $query;
        }

        // SBU Koordinator: lihat IR dari partner di bawahnya
        if ($user->isSbu()) {
            // 🔥 PERBAIKAN: Gunakan $user->sbu_id, bukan $user->id
            // Cari semua partner yang memiliki sbu_koordinator_id = user->sbu_id
            $partnerKodeList = Partner::where('sbu_koordinator_id', $user->sbu_id)
                ->pluck('kode_partner')
                ->toArray();

            // Log untuk debugging
            \Illuminate\Support\Facades\Log::info('SBU Filter - ItemRequest:', [
                'user_id' => $user->id,
                'sbu_id' => $user->sbu_id,
                'partner_count' => count($partnerKodeList),
                'partner_kodes' => $partnerKodeList
            ]);

            return $query->whereIn('kode_partner', $partnerKodeList);
        }

        // Partner: lihat IR miliknya sendiri
        if ($user->isPartner()) {
            return $query->where('user_create', $user->id);
        }

        // Default: tidak ada akses
        return $query->whereRaw('1 = 0');
    }

    public function scopeStatus($query, $status)
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Check if item request can be edited
     */
    public function isEditable(): bool
    {
        return $this->status !== self::STATUS_TERKIRIM;
    }

    /**
     * Check if item request can be deleted
     */
    public function isDeletable(): bool
    {
        return $this->status !== self::STATUS_TERKIRIM;
    }
}
