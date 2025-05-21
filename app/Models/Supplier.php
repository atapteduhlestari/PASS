<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    public $timestamps = false;
    protected $table = 'mst_supplier';
    protected $primaryKey = 'supplier_id';
    protected $fillable = ['supplier_name', 'supplier_address', 'phone', 'is_active'];

    /**
     * Relasi many-to-many ke produk melalui tabel pivot
     */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(MstProduct::class, 'mst_supplier_det', 'supplier_id', 'product_id')
            ->using(SupplierDetail::class)
            ->withPivot([
                'id',
                'unit_price',
                'qty',
                'unit_id',
                'convertion_value',
                'qty_small'
            ]);
    }

    public function supplierDetails(): HasMany
    {
        return $this->hasMany(SupplierDetail::class, 'supplier_id');
    }

    public function supplierProducts(): HasMany
    {
        return $this->supplierDetails();
    }
}
