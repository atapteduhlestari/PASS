<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WilayahIndo extends Model
{
    protected $table = 'wilayah_indo';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $casts = [
        'id' => 'string',
    ];
    protected $fillable = [
        'id',
        'parent_id',
        'tipe',
        'jenis',
        'nama',
    ];

    /* ======================
     * RELASI
     * ====================== */
    public function parent()
    {
        return $this->belongsTo(WilayahIndo::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(WilayahIndo::class, 'parent_id');
    }

    public function sbuSebagaiProvinsi()
    {
        return $this->hasMany(
            SbuKoordinatorWilayah::class,
            'provinsi_id',
            'id'
        );
    }

    public function sbuSebagaiKabupaten()
    {
        return $this->hasMany(
            SbuKoordinatorWilayah::class,
            'kabupaten_id',
            'id'
        );
    }

    public function partnersAsProvinsi()
    {
        return $this->hasMany(Partner::class, 'provinsi_id', 'id');
    }

    public function partnersAsKabupaten()
    {
        return $this->hasMany(Partner::class, 'kabupaten_id', 'id');
    }

    public function getNamaLengkapAttribute()
    {
        if ($this->tipe === 'kabkota' && $this->jenis) {
            return ucfirst($this->jenis) . ' ' . $this->nama;
        }

        return $this->nama;
    }
    public function partnerKecamatan()
{
    // Asumsi foreign key di tabel partner_kecamatan adalah 'kecamatan_id'
    return $this->hasMany(PartnerKecamatan::class, 'kecamatan_id', 'id');
}
}
