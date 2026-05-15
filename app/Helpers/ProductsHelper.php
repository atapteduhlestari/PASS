<?php

namespace App\Helpers;

use App\Models\Product;
use Illuminate\Support\Str;

class ProductsHelper
{
    public static function generateProductCode()
    {
        $prefix = 'HO.ATL.PRD';
        
        // Cari produk terakhir
        $lastProduct = Product::orderBy('id', 'desc')->first();
        
        if ($lastProduct && preg_match('/PRD-(\d+)$/', $lastProduct->kode_produk, $matches)) {
            $lastNumber = (int) $matches[1];
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        $formattedNumber = str_pad($newNumber, 4, '0', STR_PAD_LEFT);
        
        return "{$prefix}-{$formattedNumber}";
    }
      
    public static function generateSlugRandom()
    {
        $prefix = 'HO.ATL.PRD-';
        $random = Str::random(12); // 12 karakter random (huruf + angka)
        
        return "{$prefix}-{$random}";
    }
}