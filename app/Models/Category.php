<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\LogsActivity;  


class Category extends Model
{
        use LogsActivity;  // Gunakan trait
    protected $fillable = ['category_name'];

    public function productCategories()
    {
        return $this->hasMany(ProductCategory::class);
    }
    public function products()
    {
        return $this->hasMany(Product::class);
    }
    public function product()
{
    return $this->belongsToMany(Product::class, 'product_categories');
}
}