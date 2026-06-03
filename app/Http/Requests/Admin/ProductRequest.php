<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'proname' => [
                'required',
                'min:10',
                'max:30',
                'unique:products,proname,' . $id . ',id',
                'regex:/^[^$#@]+$/'
            ],
            'slug' => 'required|min:10|max:30|unique:products,slug,' . $id . ',id|regex:/^[a-zA-Z0-9-]+$/',
            'price' => 'required|numeric|min:10000|max:30000000',
            'discount_price' => 'nullable|numeric|min:0|lte:price',
            'cateid' => 'required|exists:categories,cateid',
            'brandid' => 'nullable|exists:brands,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:800',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:800',
            'description' => 'nullable|string',
            'status' => 'nullable|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'proname.required' => 'Tên sản phẩm không được để trống',
            'proname.min' => 'Tên sản phẩm phải từ :min ký tự',
            'proname.max' => 'Tên sản phẩm tối đa :max ký tự',
            'proname.unique' => 'Tên sản phẩm đã tồn tại',
            'proname.regex' => 'Tên sản phẩm không được chứa ký tự $, #, @',

            'slug.required' => 'Slug không được để trống',
            'slug.min' => 'Slug phải từ :min ký tự',
            'slug.max' => 'Slug tối đa :max ký tự',
            'slug.unique' => 'Slug đã tồn tại',
            'slug.regex' => 'Slug chỉ chứa chữ, số và dấu gạch ngang (-)',

            'price.required' => 'Giá không được để trống',
            'price.numeric' => 'Giá phải là số',
            'price.min' => 'Giá phải từ :min',
            'price.max' => 'Giá không vượt quá :max',

            'discount_price.numeric' => 'Giá giảm phải là số',
            'discount_price.min' => 'Giá giảm không được âm',
            'discount_price.lte' => 'Giá giảm phải nhỏ hơn hoặc bằng giá gốc',

            'cateid.required' => 'Loại sản phẩm không được để trống',
            'cateid.exists' => 'Loại sản phẩm không tồn tại',

            'brandid.exists' => 'Thương hiệu không tồn tại',

            'thumbnail.image' => 'Ảnh đại diện phải là hình ảnh',
            'thumbnail.mimes' => 'Ảnh đại diện chỉ chấp nhận jpg, jpeg, png',
            'thumbnail.max' => 'Ảnh đại diện tối đa 800 KB',

            'images.*.image' => 'Ảnh liên quan phải là hình ảnh',
            'images.*.mimes' => 'Ảnh liên quan chỉ chấp nhận jpg, jpeg, png',
            'images.*.max' => 'Mỗi ảnh liên quan tối đa 800 KB',

            'status.in' => 'Trạng thái không hợp lệ',
        ];
    }

    public function attributes(): array
    {
        return [
            'proname' => 'Tên sản phẩm',
            'slug' => 'Slug',
            'price' => 'Giá',
            'cateid' => 'Danh mục',
            'brandid' => 'Thương hiệu',
            'thumbnail' => 'Ảnh đại diện',
            'images.*' => 'Ảnh liên quan',
        ];
    }
}