<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TrnForecastPurchaseDet extends Model
{
    protected $table = 'trn_forecast_purchase_det';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'forecast_purchase_id',
        'product_id',
        'qty_need',
        'unit_kecil_need',
        'supplier_det_id',
        'unit_id',
        'qty',
        'convertion_value',
        'total_price',
        'qty_small',
        'unit_price',
    ];

    // Relasi ke header pembelian
    public function forecastPurchase()
    {
        return $this->belongsTo(TrnForecastPurchase::class, 'forecast_purchase_id', 'forecast_purchase_id');
    }

    // Relasi ke produk
    public function product()
    {
        return $this->belongsTo(MstProduct::class, 'product_id', 'product_id');
    }

    // Relasi ke satuan besar
    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'unit_id');
    }

    // Relasi ke detail supplier
    public function supplierDetail()
    {
        return $this->belongsTo(SupplierDetail::class, 'supplier_det_id', 'id');
    }

    // TrnForecastSalesDet.php
    public function menu()
    {
        return $this->belongsTo(Menu::class, 'menu_id', 'menu_id');
    }


    // Optional: HPP otomatis jika ingin dihitung di level model
    public function getHppAttribute()
    {
        // untuk antisipasi pembagi nol
        $totalQty = optional($this->forecastPurchase->forecastSales)->details->sum('qty_small') ?: 1;
        return round($this->total_price / $totalQty, 2);
    }
}
