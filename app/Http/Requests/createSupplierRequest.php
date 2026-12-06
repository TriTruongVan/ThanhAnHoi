<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class createSupplierRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'street' => 'required|string',
            'ward' => 'required|numeric|between:1,26',
            'city' => 'required|numeric',
            'ingredient_ids' => 'required|array',
            'ingredient_ids.*' => 'required|exists:ingredients,id',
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
            'ward.required' => 'Vui lòng chọn phường.',
            'city.required' => 'Vui lòng chọn thành phố.',

            'ingredient_ids.required' => 'Vui lòng chọn nguyên liệu.',
            'ingredient_ids.array' => 'Danh sách nguyên liệu không hợp lệ.',
            'ingredient_ids.*.exists' => 'Nguyên liệu được chọn không tồn tại.',
        ];
    }
}
