<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrnForecastSalesDet extends Model
{
    protected $table = 'trn_forecast_sales_det';
    public $timestamps = false;

    protected $fillable = [
        'forecast_id',
        'product_id',
        'qty',
    ];

    public function forecast()
    {
        return $this->belongsTo(TrnForecastSales::class, 'forecast_id', 'forecast_id');
    }

    public function product()
    {
        return $this->belongsTo(MstProduct::class, 'product_id', 'product_id');
    }
}
