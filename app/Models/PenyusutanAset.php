<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenyusutanAset extends Model
{
    protected $table = 'trn_penyusutan_aset';
    protected $fillable = ['nomor_biaya', 'forecast_id', 'tanggal'];

    public function details()
    {
        return $this->hasMany(PenyusutanAsetDet::class, 'biaya_id');
    }
    public function forecast()
    {
        return $this->belongsTo(TrnForecastSales::class, 'forecast_id');
    }
}
