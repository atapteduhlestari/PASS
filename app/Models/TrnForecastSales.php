<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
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
        'create_date',
        'update_user',
        'update_date',
    ];

    public function details()
    {
        return $this->hasMany(TrnForecastSalesDet::class, 'forecast_id');
    }
}
