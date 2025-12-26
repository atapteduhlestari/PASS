<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BiayaOperasionalDet extends Model
{
    protected $table = 'trn_biaya_operasional_det';
    protected $fillable = ['biaya_id', 'name', 'amount'];

    public function header()
    {
        return $this->belongsTo(BiayaOperasional::class, 'biaya_id');
    }
}
