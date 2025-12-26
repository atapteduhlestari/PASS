<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $table = 'mst_menu';
    protected $primaryKey = 'menu_id';
    public $timestamps = false;

    protected $fillable = [
        'menu_name',
        'product_id',
        'gambar',
    ];

    
    public function product()
    {
        return $this->belongsTo(MstProduct::class, 'product_id', 'product_id');
    }


    public function details()
    {
        return $this->hasMany(MenuDetail::class, 'menu_id', 'menu_id')->with('product');
    }

    public function bahanBaku()
    {
        return $this->details()->with('product', 'unit');
    }

    public function productWithUnits()
    {
        return $this->belongsTo(MstProduct::class, 'product_id', 'product_id')->with('productUnits.unit');
    }
}
