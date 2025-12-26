<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class TrnForecastSales extends Model
{
    protected $table = 'trn_forecast_sales';
    protected $primaryKey = 'forecast_id';
    public $timestamps = false;

    protected $fillable = [
        'forecast_no',
        'forecast_date',
        'period_start',
        'period_end',
        'create_user',
        'create_date'
    ];

    protected $casts = [
        'forecast_date' => 'datetime',
        'period_start' => 'datetime',
        'period_end' => 'datetime',
        'create_date' => 'datetime',
        'update_date' => 'datetime',
    ];


    public function details()
    {
        return $this->hasMany(TrnForecastSalesDet::class, 'forecast_id');
    }

    // public function purchaseHeaders()
    // {
    //     return $this->hasMany(TrnForecastPurchase::class, 'forecast_id', 'forecast_id');
    // }

    public function getFormattedPeriodAttribute()
    {
        return Carbon::parse($this->period_start)->format('d M Y') . ' - ' .
            Carbon::parse($this->period_end)->format('d M Y');
    }

}
