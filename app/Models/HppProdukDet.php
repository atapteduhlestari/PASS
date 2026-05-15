<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity; 

class HppProdukDet extends Model
{
     use LogsActivity;  // Gunakan trait

    protected $table = 'trn_hpp_produk_det';
    protected $primaryKey = 'id';

    protected $fillable = [
        'hpp_produk_id',
        'product_id',
        'hpp_price',
        'keterangan',
    ];

    // Relasi ke HPP Produk induk
    public function hppProduk()
    {
        return $this->belongsTo(HppProduk::class, 'hpp_produk_id');
    }

    // Relasi ke bahan baku (product)
    public function product()
    {
        return $this->belongsTo(MstProduct::class, 'product_id', 'product_id');
    }
}
