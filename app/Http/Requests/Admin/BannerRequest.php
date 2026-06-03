<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'bannername' => [
                'required',
                'min:3',
                'max:255',
                'regex:/^[\pL\s0-9\-]+$/u',
            ],

            'slug' => [
                'required',
                'min:3',
                'max:255',
                'regex:/^[a-z0-9\-]+$/',
                Rule::unique('banners', 'slug')->ignore($id),
            ],

            'thumbnail' => [
                $this->isMethod('post') ? 'nullable' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'link' => [
                'nullable',
                'max:255',
            ],

            'position' => [
                'required',
                'max:100',
                'regex:/^[a-zA-Z0-9_\-]+$/',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:1',
            ],

            'description' => [
                'nullable',
                'max:1000',
            ],

            'status' => [
                'nullable',
                'in:1',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'bannername.required' => 'Vui lòng nhập tên banner',
            'bannername.min' => 'Tên banner phải có ít nhất 3 ký tự',
            'bannername.max' => 'Tên banner không được vượt quá 255 ký tự',
            'bannername.regex' => 'Tên banner không được chứa ký tự đặc biệt',

            'slug.required' => 'Vui lòng nhập slug',
            'slug.min' => 'Slug phải có ít nhất 3 ký tự',
            'slug.max' => 'Slug không được vượt quá 255 ký tự',
            'slug.regex' => 'Slug chỉ được chứa chữ thường, số và dấu gạch ngang',
            'slug.unique' => 'Slug đã tồn tại',

            'thumbnail.image' => 'File phải là hình ảnh',
            'thumbnail.mimes' => 'Ảnh chỉ được có định dạng jpg, jpeg, png hoặc webp',
            'thumbnail.max' => 'Ảnh không được vượt quá 2MB',

            'link.max' => 'Link không được vượt quá 255 ký tự',

            'position.required' => 'Vui lòng nhập vị trí hiển thị',
            'position.max' => 'Vị trí không được vượt quá 100 ký tự',
            'position.regex' => 'Vị trí chỉ được chứa chữ, số, gạch ngang hoặc gạch dưới',

            'sort_order.required' => 'Vui lòng nhập thứ tự hiển thị',
            'sort_order.integer' => 'Thứ tự hiển thị phải là số nguyên',
            'sort_order.min' => 'Thứ tự hiển thị phải lớn hơn hoặc bằng 1',

            'description.max' => 'Mô tả không được vượt quá 1000 ký tự',
        ];
    }
}