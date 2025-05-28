<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrnForecastPurchase extends Model
{
    protected $table = 'trn_forecast_purchase';
    protected $primaryKey = 'forecast_purchase_id';
    public $timestamps = false;

    protected $fillable = [
        'forecast_no',
        'forecast_date',
        'forecast_id', // relasi ke TrnForecastSales
        'create_user',
        'update_user',
        'update_date',
    ];

    protected $casts = [
        'forecast_date' => 'date',
        'update_date' => 'datetime',
    ];

    public function forecastSales()
    {
        return $this->belongsTo(TrnForecastSales::class, 'forecast_id', 'forecast_id');
    }

    public function details()
    {
        return $this->hasMany(TrnForecastPurchaseDet::class, 'forecast_purchase_id', 'forecast_purchase_id');
    }
}
