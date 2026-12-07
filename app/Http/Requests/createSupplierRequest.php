<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'street' => 'required|string|max:255',
            'ward' => 'required|numeric|between:1,26',

            'ingredient_ids' => 'required|array|min:1',
            'ingredient_ids.*' => 'required|integer|distinct|exists:ingredients,id',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Vui lòng nhập tên đại lý.',
            'name.string' => 'Tên đại lý phải là chuỗi ký tự.',
            'name.max' => 'Tên đại lý không được vượt quá 255 ký tự.',

            'phone.required' => 'Vui lòng nhập số điện thoại.',
            'phone.string' => 'Số điện thoại không hợp lệ.',
            'phone.max' => 'Số điện thoại không được vượt quá 20 ký tự.',

            'street.required' => 'Vui lòng nhập tên đường.',
            'street.string' => 'Tên đường không hợp lệ.',
            'street.max' => 'Tên đường không được vượt quá 255 ký tự.',

            'ward.required' => 'Vui lòng chọn phường.',
            'ward.numeric' => 'Phường không hợp lệ.',

            'ingredient_ids.required' => 'Vui lòng chọn nguyên liệu.',
            'ingredient_ids.array' => 'Danh sách nguyên liệu không hợp lệ.',
            'ingredient_ids.min' => 'Vui lòng chọn ít nhất một nguyên liệu.',
            'ingredient_ids.*.required' => 'Nguyên liệu không được để trống.',
            'ingredient_ids.*.integer' => 'ID nguyên liệu không hợp lệ.',
            'ingredient_ids.*.distinct' => 'Không được chọn trùng nguyên liệu.',
            'ingredient_ids.*.exists' => 'Nguyên liệu được chọn không tồn tại.',
        ];
    }
}