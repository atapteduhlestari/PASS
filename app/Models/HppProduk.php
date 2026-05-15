<?php

namespace App\Models;
use App\Traits\LogsActivity; 

use Illuminate\Database\Eloquent\Model;

class HppProduk extends Model
{
     use LogsActivity;  // Gunakan trait

    protected $table = 'trn_hpp_produk';
    protected $primaryKey = 'id';

    protected $fillable = [
        'menu_id',
        'forecast_id',
        'total_bahan',
        'total_biaya',
        'hpp_final',
    ];


    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id', 'menu_id');
    }


    public function forecast()
    {
        return $this->belongsTo(TrnForecastSales::class, 'forecast_id', 'forecast_id');
    }


    public function details()
    {
        return $this->hasMany(HppProdukDet::class, 'hpp_produk_id', 'id');
    }
}
