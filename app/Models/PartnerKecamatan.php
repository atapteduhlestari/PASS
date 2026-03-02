<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PartnerKecamatan extends Model
{
    use HasFactory;

    protected $table = 'partner_kecamatan';

    /* ======================
     * MASS ASSIGNMENT
     * ====================== */
    protected $fillable = [
        'partner_induk_id',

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
        'kecamatan_id',

        'sbu_koordinator_id',

        'status_partner',

        'upload_foto_pribadi',
        'upload_foto_kantor',

        'is_active',
    ];

    /* ======================
     * CASTING
     * ====================== */
    protected $casts = [
        'is_active' => 'boolean',
        'provinsi_id' => 'string',
        'kabupaten_id' => 'string',
        'kecamatan_id' => 'string',
    ];

    /* ======================
     * RELASI
     * ====================== */

    // Relasi ke Partner Induk
    public function partnerInduk()
    {
        return $this->belongsTo(Partner::class, 'partner_induk_id');
    }

    // Relasi ke Provinsi
    public function provinsi()
    {
        return $this->belongsTo(WilayahIndo::class, 'provinsi_id', 'id');
    }

    // Relasi ke Kabupaten
    public function kabupaten()
    {
        return $this->belongsTo(WilayahIndo::class, 'kabupaten_id', 'id');
    }

    // Relasi ke Kecamatan
    public function kecamatan()
    {
        return $this->belongsTo(WilayahIndo::class, 'kecamatan_id', 'id');
    }

    // Relasi ke SBU
    public function sbuKoordinator()
    {
        return $this->belongsTo(SbuKoordinator::class, 'sbu_koordinator_id');
    }

    /* ======================
     * QUERY SCOPE
     * ====================== */

    public function scopeAktif($query)
    {
        return $query->where('status_partner', 'aktif');
    }

    public function scopeNonaktif($query)
    {
        return $query->where('status_partner', 'nonaktif');
    }

    /* ======================
     * ACCESSOR
     * ====================== */

    public function getNamaLengkapWilayahAttribute()
    {
        return optional($this->kecamatan)->nama_lengkap
            ?? optional($this->kecamatan)->nama;
    }

    public function keanggotaan()
    {
        return $this->belongsTo(
            \App\Models\MasterKeanggotaan::class,
            'keanggotaan_id'
        );
    }
}
