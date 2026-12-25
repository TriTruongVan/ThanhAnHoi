<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class updateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:11',
            'street' => 'required|string|max:255',
            'ward' => 'required|integer',

            // Danh sách nguyên liệu
            'ingredient_ids' => 'required|array',
            'ingredient_ids.*' => 'required|integer|exists:ingredients,id',
        ];
    }
}
