<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiayaOperasional extends Model
{
    protected $table = 'trn_biaya_operasional';
    protected $fillable = ['nomor_biaya', 'forecast_id', 'tanggal'];

    public function details()
    {
        return $this->hasMany(BiayaOperasionalDet::class, 'biaya_id');
    }

    public function forecast()
    {
        return $this->belongsTo(TrnForecastSales::class, 'forecast_id');
    }
}
