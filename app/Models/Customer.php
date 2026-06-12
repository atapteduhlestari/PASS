<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Traits\LogsActivity;  

class Customer extends Model
{
    use HasFactory;
       use LogsActivity;  // Gunakan trait

    protected $table = 'customers';

    protected $fillable = [
        'partner_id',
        'sbu_koordinator_id',
        'customer_type_id',
        'company_name',
        'customer_name',
        'email',
        'phone',
        'address',
        'tgl_lahir',
        'latitude',
        'longitude',
        'maps_address',
        'npwp',
        'slug'
    ];

    /**
     * Relasi ke Partner (pemilik customer)
     */
    public function partner()
    {
        return $this->belongsTo(Partner::class, 'partner_id');
    }

    /**
     * Relasi ke SBU Koordinator
     */
    public function sbuKoordinator()
    {
        return $this->belongsTo(SbuKoordinator::class, 'sbu_koordinator_id');
    }

    /**
     * Relasi ke Customer Type
     */
    public function customerType()
    {
        return $this->belongsTo(CustomerType::class, 'customer_type_id');
    }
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
