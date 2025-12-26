<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiayaOverhead extends Model
{
    protected $table = 'trn_biaya_overhead';
    protected $fillable = ['nomor_biaya', 'forecast_id', 'tanggal'];

    public function details()
    {
        return $this->hasMany(BiayaOverheadDet::class, 'biaya_id');
    }
    public function forecast()
    {
        return $this->belongsTo(TrnForecastSales::class, 'forecast_id');
    }
}
