<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Menu extends Model
{
    use HasFactory;

    protected $table = 'mst_menu';
    protected $primaryKey = 'menu_id';
    public $timestamps = false;

    protected $fillable = [
        'menu_name',
        'product_id',
        'gambar',
    ];

    public function details()
    {
        return $this->hasMany(MenuDetail::class, 'menu_id', 'menu_id');
    }

    public function product()
    {
        return $this->belongsTo(MstProduct::class, 'product_id');
    }
}

