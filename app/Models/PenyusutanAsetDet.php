<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenyusutanAsetDet extends Model
{
    protected $table = 'trn_penyusutan_aset_det';
    protected $fillable = ['biaya_id', 'name', 'amount', 'umur_bulan', 'penyusutan_perbulan'];

    public function header()
    {
        return $this->belongsTo(PenyusutanAset::class, 'biaya_id');
    }
}
