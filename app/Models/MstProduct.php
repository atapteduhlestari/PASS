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
        return $this->hasMany(ProductUnit::class, 'product_id')->with('unit');
    }

    public function primaryUnit()
    {
        return $this->hasOne(ProductUnit::class, 'product_id');
    }

    public function categoryRelation()
    {
        return $this->hasOne(ProductCategory::class, 'product_id');
    }

    public function suppliers()
    {
        return $this->belongsToMany(Supplier::class, 'mst_supplier_det', 'product_id', 'supplier_id')
            ->using(SupplierDetail::class)
            ->withPivot(['unit_price', 'qty', 'unit_id', 'convertion_value', 'qty_small']);
    }
    public function menu()
    {
        return $this->hasOne(Menu::class, 'product_id', 'product_id');
    }
    public function bahanBakus()
    {
        return $this->menu ? $this->menu->details : collect(); // collection kosong jika tidak ada menu
    }

    public function forecastDetails()
    {
        return $this->hasMany(TrnForecastSalesDet::class, 'product_id', 'product_id');
    }
}
