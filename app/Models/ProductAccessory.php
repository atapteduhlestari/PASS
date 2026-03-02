<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProductAccessory extends Model
{
    use HasFactory;

    protected $table = 'product_accessories';

    protected $fillable = [
        'product_id',
        'accessory_id',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    public function accessory()
    {
        return $this->belongsTo(Product::class, 'accessory_id');
    }
}
