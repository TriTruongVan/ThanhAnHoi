<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIngredientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'unit' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên nguyên liệu',
            'name.string' => 'Tên nguyên liệu phải là chuỗi',
            'name.max' => 'Tên nguyên liệu không được vượt quá 255 ký tự',

            'unit.required' => 'Vui lòng nhập đơn vị tính',
            'unit.string' => 'Đơn vị tính phải là chuỗi',
            'unit.max' => 'Đơn vị tính không được vượt quá 255 ký tự',
        ];
    }
}
