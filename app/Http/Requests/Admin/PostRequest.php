<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'title' => 'required|min:10|max:255|unique:posts,title,' . $id . ',id',
            'userid' => 'nullable|exists:users,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:800',
            'content' => 'required|min:20',
            'status' => 'nullable|in:0,1',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => ':attribute không được để trống',
            'title.min' => ':attribute phải có ít nhất :min ký tự',
            'title.max' => ':attribute tối đa :max ký tự',
            'title.unique' => ':attribute đã tồn tại',

            'userid.exists' => ':attribute không tồn tại',

            'image.image' => ':attribute phải là hình ảnh',
            'image.mimes' => ':attribute chỉ chấp nhận jpg, jpeg, png',
            'image.max' => ':attribute tối đa 800 KB',

            'content.required' => ':attribute không được để trống',
            'content.min' => ':attribute phải có ít nhất :min ký tự',

            'status.in' => ':attribute không hợp lệ',
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'Tiêu đề',
            'userid' => 'Tác giả',
            'image' => 'Hình ảnh',
            'content' => 'Nội dung',
            'status' => 'Trạng thái',
        ];
    }
}