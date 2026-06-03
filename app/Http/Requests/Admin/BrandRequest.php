<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BrandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'brandname' => 'required|min:3|max:20|unique:brands,brandname,' . $id . ',id',
            'slug' => 'required|min:3|max:20|regex:/^[a-zA-Z0-9-]+$/|unique:brands,slug,' . $id . ',id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:100',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute không được để trống',
            'unique' => ':attribute đã tồn tại',

            'brandname.min' => ':attribute phải có ít nhất :min ký tự',
            'brandname.max' => ':attribute tối đa :max ký tự',

            'slug.min' => ':attribute phải có ít nhất :min ký tự',
            'slug.max' => ':attribute tối đa :max ký tự',
            'slug.regex' => ':attribute chỉ chứa chữ, số và dấu gạch ngang (-)',

            'thumbnail.image' => ':attribute phải là hình ảnh',
            'thumbnail.mimes' => ':attribute chỉ chấp nhận jpg, jpeg, png',
            'thumbnail.max' => ':attribute tối đa 100 KB',
        ];
    }

    public function attributes(): array
    {
        return [
            'brandname' => 'Tên thương hiệu',
            'slug' => 'Slug',
            'thumbnail' => 'Hình ảnh',
        ];
    }
}