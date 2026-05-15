<?php

namespace App\Observers;

use App\Models\Product;
use App\Helpers\ProductsHelper;

class ProductObserver
{
    public function creating(Product $product)
    {
        if (empty($product->kode_produk)) {
            $product->kode_produk = ProductsHelper::generateProductCode();
        }
        if (empty($product->slug)) {
            $product->slug = ProductsHelper::generateSlugRandom();
        }
    }
}