<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class TrnForecastSalesDet extends Model
{
    protected $table = 'trn_forecast_sales_det';
    protected $fillable = [
        'forecast_id',
        'menu_id',
        'unit_id',
        'qty',
        'convertion_value',
        'qty_small',
        'unit_price',
        'update_user'
    ];

    public $timestamps = false;


    // public function details()
    // {
    //     return $this->hasMany(TrnForecastSalesDet::class, 'forecast_id')->with('menu');
    // }



    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id'); // Ganti Menu dengan model sesuai tabel yang dimaksud
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function updatePrices()
    {
        foreach ($this->details as $detail) {
            $latestPrice = DB::table('trn_selling_price_det')
                ->where('menu_id', $detail->menu_id)
                ->orderBy('id', 'desc')
                ->value('harga_jual_final');

            if ($latestPrice) {
                $detail->update(['unit_price' => $latestPrice]);
            }
        }
    }
    
}
