<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MstProduct extends Model
{
    protected $table = 'mst_product';
    protected $primaryKey = 'product_id';
    public $timestamps = false;

    protected $fillable = [
        'product_name', 
        'product_type'
    ];

    public function productUnits()
    {
        return $this->hasMany(ProductUnit::class, 'product_id');
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'mst_supplier_det', 'product_id', 'supplier_id')
            ->using(SupplierDetail::class)
            ->withPivot(['unit_price', 'qty', 'unit_id', 'convertion_value', 'qty_small']);
    }
}
