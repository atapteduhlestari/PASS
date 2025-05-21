<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductUnit extends Model
{
    protected $table = 'mst_product_unit';
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'unit_id',
        'unit_id_small',
        'convertion_value',
        'unit_price',
        'unit_price_small'
    ];

    public function product()
    {
        return $this->belongsTo(MstProduct::class, 'product_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }

    public function unitSmall()
    {
        return $this->belongsTo(Unit::class, 'unit_id_small');
    }
}
