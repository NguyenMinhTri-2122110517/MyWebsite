<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        $rules = [
            'username' => 'required|min:3|max:50|unique:users,username,' . $id . ',id',
            'fullname' => 'required|min:3|max:100',
            'email' => 'required|email|unique:users,email,' . $id . ',id',
            'role' => 'required|in:0,1',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:800',
        ];

        if ($this->isMethod('post')) {
            $rules['password'] = 'required|min:5|max:50';
        } else {
            $rules['password'] = 'nullable|min:5|max:50';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'username.required' => ':attribute không được để trống',
            'username.min' => ':attribute phải có ít nhất :min ký tự',
            'username.max' => ':attribute tối đa :max ký tự',
            'username.unique' => ':attribute đã tồn tại',

            'fullname.required' => ':attribute không được để trống',
            'fullname.min' => ':attribute phải có ít nhất :min ký tự',
            'fullname.max' => ':attribute tối đa :max ký tự',

            'email.required' => ':attribute không được để trống',
            'email.email' => ':attribute không đúng định dạng',
            'email.unique' => ':attribute đã tồn tại',

            'password.required' => ':attribute không được để trống',
            'password.min' => ':attribute phải có ít nhất :min ký tự',
            'password.max' => ':attribute tối đa :max ký tự',

            'role.required' => ':attribute không được để trống',
            'role.in' => ':attribute không hợp lệ',

            'thumbnail.image' => ':attribute phải là hình ảnh',
            'thumbnail.mimes' => ':attribute chỉ chấp nhận jpg, jpeg, png',
            'thumbnail.max' => ':attribute tối đa 800 KB',
        ];
    }

    public function attributes(): array
    {
        return [
            'username' => 'Tên đăng nhập',
            'fullname' => 'Họ tên',
            'email' => 'Email',
            'password' => 'Mật khẩu',
            'role' => 'Role',
            'thumbnail' => 'Ảnh đại diện',
        ];
    }
}