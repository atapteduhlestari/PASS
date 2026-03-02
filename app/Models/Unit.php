<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'mst_unit';
    protected $primaryKey = 'unit_id';
    public $timestamps = false;

    protected $fillable = ['unit_name'];

    public function products()
    {
        return $this->hasMany(Product::class, 'unit_id', 'unit_id');
    }
}
