<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExtraBonusTierRequest extends FormRequest
{
    public function authorize()
    {
        return auth()->user()->isAdmin();
    }

    public function rules()
    {
        return [
            'code' => 'required|string|max:20|unique:extra_bonus_tiers,code,' . $this->extra_bonus_tier,
            'name' => 'nullable|string|max:100',
            'min_amount' => 'required|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:' . ($this->min_amount ?? 0),
            'percentage' => 'required|numeric|min:0|max:100',
            'order' => 'required|integer|min:0',
            'is_active' => 'boolean',
            'description' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'code.required' => 'Kode tier wajib diisi.',
            'code.unique' => 'Kode tier sudah digunakan.',
            'min_amount.required' => 'Nilai minimal wajib diisi.',
            'percentage.required' => 'Persentase wajib diisi.',
            'max_amount.min' => 'Nilai maksimal harus lebih besar dari nilai minimal.',
        ];
    }
}
