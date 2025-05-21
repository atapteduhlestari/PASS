<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MenuDetail extends Model
{
    use HasFactory;

    protected $table = 'mst_menu_det';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'menu_id',
        'product_id',
        'qty',
        'unit_id',
        'convertion_value',
        'qty_small',
    ];

    public function product()
    {
        return $this->belongsTo(MstProduct::class, 'product_id');
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class, 'unit_id');
    }
}
