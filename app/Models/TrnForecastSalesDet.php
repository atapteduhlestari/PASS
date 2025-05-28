<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrnForecastSalesDet extends Model
{
    protected $table = 'trn_forecast_sales_det';
    protected $fillable = [
        'forecast_id',
        'product_id',
        'unit_id',
        'qty',
        'convertion_value',
        'qty_small',
        'unit_price',
        'update_user'
    ];

    public $timestamps = false;

    public function product()
    {
        return $this->belongsTo(MstProduct::class, 'product_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}
