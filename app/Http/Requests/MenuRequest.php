<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
{
    public function rules()
    {
        return [
            'menu_name' => 'required|string|max:255',
            'product_id' => 'required|exists:mst_product,product_id',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'bahan_baku.*.product_id' => 'required|exists:mst_product,product_id',
            'bahan_baku.*.qty' => 'required|numeric|min:0',
            'bahan_baku.*.unit_id' => 'required|exists:mst_unit,unit_id',
            'bahan_baku.*.convertion_value' => 'required|numeric|min:0.0001',
        ];
    }
}
