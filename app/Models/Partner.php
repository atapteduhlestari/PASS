<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Support\Str;  
use App\Traits\LogsActivity; 


class Partner extends Authenticatable
{
    use HasFactory;
         use LogsActivity;  // Gunakan trait

    protected $table = 'partners';

    /* ======================
     * MASS ASSIGNMENT
     * ====================== */
    protected $fillable = [
        'kode_partner',
        'nama_perusahaan',
        'nama_pic',
        'tipe',
        'email',
        'no_hp',

        'no_ktp',
        'upload_foto_ktp',

        'no_npwp',
        'upload_foto_npwp',

        'keanggotaan_id',

        'alamat',
        'latitude',
        'longitude',

        'provinsi_id',
        'kabupaten_id',
        'sbu_koordinator_id',

        'status_partner',

        'nomor_kontrak',
        'masa_berlaku_kontrak_dari',
        'masa_berlaku_kontrak_sampai',
        'mulai_bergabung',

        'upload_foto_pribadi',
        'upload_foto_kantor',

        'password',
        'is_active',
        'partner_temporary',
        'slug'
    ];

    /* ======================
     * HIDDEN
     * ====================== */
    protected $hidden = [
        'password',
    ];

    /* ======================
     * CASTING
     * ====================== */
    protected $casts = [
        'is_active' => 'boolean',
        'provinsi_id' => 'string',
        'kabupaten_id' => 'string',
        'masa_berlaku_kontrak_dari' => 'date',
        'masa_berlaku_kontrak_sampai' => 'date',
        'mulai_bergabung' => 'date',
        'parent_partner_id',
    ];

    /* ======================
     * RELASI
     * ====================== */
    public function parentPartner()
    {
        return $this->belongsTo(Partner::class, 'parent_partner_id');
    }

    public function provinsi()
{
    return $this->belongsTo(WilayahIndo::class, 'provinsi_id', 'id');
}

public function kabupaten()
{
    return $this->belongsTo(WilayahIndo::class, 'kabupaten_id', 'id');
}

    public function partnerKecamatans()
    {
        return $this->hasMany(Partner::class, 'parent_partner_id');
    }
    public function itemRequests()
    {
        return $this->hasMany(ItemRequest::class, 'kode_partner', 'kode_partner');
    }
    public function customers()
    {
        return $this->hasMany(Customer::class);
    }

    public function partnerKecamatan()
    {
        return $this->hasMany(PartnerKecamatan::class, 'partner_induk_id');
    }

    public function sbuKoordinator()
    {
        return $this->belongsTo(SbuKoordinator::class, 'sbu_koordinator_id');
    }


    /* ======================
     * ACCESSOR & MUTATOR
     * ====================== */

    /**
     * Otomatis set kode_partner dari kabupaten
     * contoh: 01.01 → PR-01.01-0001 (bisa dikembangkan)
     */
    public static function generateKodePartner($kabupatenId)
    {
        $baseKode = $kabupatenId;

        $lastPartner = self::where('kabupaten_id', $kabupatenId)
            ->where('kode_partner', 'like', $baseKode . '-%')
            ->orderByDesc('kode_partner')
            ->first();

        if (!$lastPartner) {
            $urutan = 1;
        } else {
            $lastNumber = (int) substr($lastPartner->kode_partner, -3);
            $urutan = $lastNumber + 1;
        }

        return $baseKode . '-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);
    }



    /* ======================
     * QUERY SCOPE
     * ====================== */

    public function scopeAktif($query)
    {
        return $query->where('status_partner', 'aktif');
    }

    public function scopeCalon($query)
    {
        return $query->where('status_partner', 'calon');
    }
    public function scopeTidakAktif($query)
    {
        return $query->where('status_partner', 'tidak aktif');
    }

    public function keanggotaan()
    {
        return $this->belongsTo(\App\Models\MasterKeanggotaan::class, 'keanggotaan_id');
    }

    /* ======================
     * HELPERS
     * ====================== */

    public function isAktif(): bool
    {
        return $this->status_partner === 'aktif';
    }

    public function kontrakMasihAktif(): bool
    {
        if (!$this->masa_berlaku_kontrak_sampai) {
            return false;
        }

        return now()->lessThanOrEqualTo($this->masa_berlaku_kontrak_sampai);
    }

    public function getPeriodeKontrakAttribute()
    {
        if (!$this->masa_berlaku_kontrak_dari || !$this->masa_berlaku_kontrak_sampai) {
            return '-';
        }

        return $this->masa_berlaku_kontrak_dari->format('d M Y')
            . ' - ' .
            $this->masa_berlaku_kontrak_sampai->format('d M Y');
    }
     // Route binding pakai slug
    public function getRouteKeyName()
    {
        return 'slug';
    }
    
    // Auto generate slug saat create
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->slug = static::generateUniqueSlug();
        });
    }
    
    // Generate unique slug 16 karakter
    public static function generateUniqueSlug($length = 16)
    {
        do {
            $slug = Str::random($length);
        } while (static::where('slug', $slug)->exists());
        
        return $slug;
    }

    
}
