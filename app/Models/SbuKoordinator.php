<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;  
use App\Traits\LogsActivity; 


class SbuKoordinator extends Model
{
    use HasFactory, SoftDeletes;
  use LogsActivity;  // Gunakan trait


    protected $table = 'sbu_koordinators';

    protected $fillable = [
        'nama_sbu',
        'penanggung_jawab',
        'email',
        'telp',
        'alamat',
        'slug'
    ];

    /* ======================
     * RELASI
     * ====================== */

    public function wilayah()
    {
        return $this->hasMany(
            SbuKoordinatorWilayah::class,
            'sbu_koordinator_id',
            'id'
        );
    }

    /**
     * Ambil SEMUA provinsi yang dimiliki SBU
     */
    public function provinsis()
    {
        return $this->hasManyThrough(
            WilayahIndo::class,
            SbuKoordinatorWilayah::class,
            'sbu_koordinator_id', // FK di tabel perantara
            'id',                 // PK di wilayah_indo
            'id',                 // PK di sbu_koordinators
            'provinsi_id'         // FK ke wilayah_indo
        );
    }
    public function partners()
    {
        return $this->hasMany(Partner::class, 'sbu_koordinator_id');
    }
    public function customers()
    {
        return $this->hasMany(Customer::class, 'sbu_koordinator_id');
    }
    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($model) {
            $model->slug = static::generateUniqueSlug();
        });
    }
    
    public static function generateUniqueSlug($length = 16)
    {
        do {
            $slug = Str::random($length);
        } while (static::where('slug', $slug)->exists());
        
        return $slug;
    }
     public function getRouteKeyName()
    {
        return 'slug';
    }
}
