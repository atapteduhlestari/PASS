<?php

namespace App\Models;

use Illuminate\Support\Facades\Route;
use Illuminate\Database\Eloquent\Relations\Pivot;

class SupplierDetail extends Pivot
{
    protected $table = 'mst_supplier_det';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'supplier_id',
        'product_id',
        'unit_price',
        'qty',
        'unit_id',
        'convertion_value',
        'qty_small',
    ];

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id', 'unit_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', 'supplier_id');
    }

    public function product()
    {
        return $this->belongsTo(MstProduct::class, 'product_id', 'product_id')
            ->withDefault([
                'product_name' => 'Produk Dihapus',
                'product_type' => 'Tidak Diketahui'
            ]);
    }
    
}
Route::get('/api/suppliers_by_product/{productId}', function ($productId) {
    $suppliers = SupplierDetail::where('product', $productId)
        ->select('id', 'unit_price', 'convertion_value', 'unit_id', 'supplier as supplier_id')
        ->with('supplier') // relasi supplier jika ada
        ->get()
        ->map(function ($item) {
            return [
                'id' => $item->id,
                'unit_price' => $item->unit_price,
                'convertion_value' => $item->convertion_value,
                'unit_id' => $item->unit_id,
                'name' => optional($item->supplier)->supplier_name ?? 'Supplier ' . $item->supplier,
            ];
        });

    return response()->json($suppliers);
});
