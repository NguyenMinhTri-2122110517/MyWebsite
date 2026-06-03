<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        $list = Category::select('cateid', 'catename', 'thumbnail', 'status')
            ->orderBy('catename', 'asc')
            ->paginate(5);

        return view('admin.category.index', compact('list'));
    }

    public function trash()
    {
        $list = Category::onlyTrashed()
            ->select('cateid', 'catename', 'thumbnail', 'status')
            ->orderBy('catename', 'asc')
            ->paginate(5);

        return view('admin.category.trash', compact('list'));
    }

    public function create()
    {
        return view('admin.category.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'catename' => 'required|min:10|max:50|unique:categories,catename',
            'slug' => 'required|min:10|max:50|unique:categories,slug|regex:/^[a-zA-Z0-9-]+$/',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:100',
        ], [
            'catename.required' => 'Tên loại sản phẩm không được để trống',
            'catename.min' => 'Tên phải có độ dài tối thiểu :min ký tự',
            'catename.max' => 'Tên phải có độ dài tối đa :max ký tự',
            'catename.unique' => 'Tên đã tồn tại',

            'slug.required' => 'Slug không được để trống',
            'slug.min' => 'Slug phải có độ dài tối thiểu :min ký tự',
            'slug.max' => 'Slug phải có độ dài tối đa :max ký tự',
            'slug.unique' => 'Slug đã tồn tại',
            'slug.regex' => 'Slug chỉ gồm chữ, số và dấu gạch ngang (-)',

            'thumbnail.image' => 'Tệp phải là hình ảnh',
            'thumbnail.mimes' => 'Ảnh chỉ chấp nhận jpg, jpeg, png',
            'thumbnail.max' => 'Ảnh tối đa 100 KB',
        ]);

        try {
            $filename = 'default.png';

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = Str::slug($request->catename) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('categories', $filename, 'public');
            }

            Category::create([
                'catename' => $request->catename,
                'slug' => $request->slug,
                'description' => $request->description,
                'thumbnail' => $filename,
                'status' => $request->has('status') ? 1 : 0,
            ]);

            return redirect()->route('ad.cate.index')
                ->with('success', 'Thêm danh mục thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện thất bại')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $model = Category::findOrFail($id);
        return view('admin.category.edit', compact('model'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'catename' => 'required|min:10|max:50|unique:categories,catename,' . $id . ',cateid',
            'slug' => 'required|min:10|max:50|regex:/^[a-zA-Z0-9-]+$/|unique:categories,slug,' . $id . ',cateid',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:100',
        ], [
            'catename.required' => 'Tên loại sản phẩm không được để trống',
            'catename.min' => 'Tên phải có độ dài tối thiểu :min ký tự',
            'catename.max' => 'Tên phải có độ dài tối đa :max ký tự',
            'catename.unique' => 'Tên đã tồn tại',

            'slug.required' => 'Slug không được để trống',
            'slug.min' => 'Slug phải có độ dài tối thiểu :min ký tự',
            'slug.max' => 'Slug phải có độ dài tối đa :max ký tự',
            'slug.unique' => 'Slug đã tồn tại',
            'slug.regex' => 'Slug chỉ gồm chữ, số và dấu gạch ngang (-)',

            'thumbnail.image' => 'Tệp phải là hình ảnh',
            'thumbnail.mimes' => 'Ảnh chỉ chấp nhận jpg, jpeg, png',
            'thumbnail.max' => 'Ảnh tối đa 100 KB',
        ]);

        try {
            $model = Category::findOrFail($id);
            $filename = $model->thumbnail;

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = Str::slug($request->catename) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('categories', $filename, 'public');

                if ($model->thumbnail && $model->thumbnail !== 'default.png') {
                    Storage::disk('public')->delete('categories/' . $model->thumbnail);
                }
            }

            $model->update([
                'catename' => $request->catename,
                'slug' => $request->slug,
                'description' => $request->description,
                'thumbnail' => $filename,
                'status' => $request->has('status') ? 1 : 0,
            ]);

            return redirect()->route('ad.cate.index')
                ->with('success', 'Cập nhật danh mục thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện thất bại')
                ->withInput();
        }
    }

    // Xóa mềm
    public function destroy($id)
    {
        $model = Category::findOrFail($id);
        $model->delete();

        return redirect()->route('ad.cate.index')
            ->with('success', 'Đã chuyển danh mục vào thùng rác');
    }

    // Khôi phục
    public function restore($id)
    {
        Category::withTrashed()->where('cateid', $id)->restore();

        return redirect()->route('ad.cate.trash')
            ->with('success', 'Khôi phục danh mục thành công');
    }

    // Xóa vĩnh viễn
    public function forceDelete($id)
    {
        $model = Category::withTrashed()->findOrFail($id);

        if ($model->thumbnail && $model->thumbnail !== 'default.png') {
            Storage::disk('public')->delete('categories/' . $model->thumbnail);
        }

        $model->forceDelete();

        return redirect()->route('ad.cate.trash')
            ->with('success', 'Xóa vĩnh viễn danh mục thành công');
    }
}