<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity; 

class ExtraBonusTier extends Model
{
    use HasFactory;
     use LogsActivity;  // Gunakan trait


    protected $fillable = [
        'code',
        'name',
        'min_amount',
        'max_amount',
        'percentage',
        'order',
        'is_active',
        'description'
    ];

    protected $casts = [
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'percentage' => 'decimal:2',
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get tier percentage based on sales amount
     */
    public static function getTierByAmount($amount)
    {
        return self::where('is_active', true)
            ->where('min_amount', '<=', $amount)
            ->where(function ($query) use ($amount) {
                $query->where('max_amount', '>=', $amount)
                    ->orWhereNull('max_amount');
            })
            ->orderBy('order')
            ->first();
    }

    /**
     * Get all active tiers ordered
     */
    public static function getActiveTiers()
    {
        return self::where('is_active', true)
            ->orderBy('order')
            ->get();
    }
}
