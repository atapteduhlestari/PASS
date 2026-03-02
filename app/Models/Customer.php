<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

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
        'latitude',
        'longitude',
        'maps_address',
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
}
