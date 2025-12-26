<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiayaOverheadDet extends Model
{
    protected $table = 'trn_biaya_overhead_det';
    protected $fillable = ['biaya_id', 'name', 'amount'];

    public function header()
    {
        return $this->belongsTo(BiayaOverhead::class, 'biaya_id');
    }
}
