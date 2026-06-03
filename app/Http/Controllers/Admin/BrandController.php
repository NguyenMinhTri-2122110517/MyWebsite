<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BrandRequest;
use App\Models\Brand;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BrandController extends Controller
{
    public function index()
    {
        $list = Brand::orderBy('brandname', 'asc')->paginate(5);
        return view('admin.brand.index', compact('list'));
    }

    public function trash()
    {
        $list = Brand::onlyTrashed()->orderBy('brandname', 'asc')->paginate(5);
        return view('admin.brand.trash', compact('list'));
    }

    public function create()
    {
        return view('admin.brand.create');
    }

    public function store(BrandRequest $request)
    {
        try {
            $filename = 'default.png';

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = Str::slug($request->brandname) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('brands', $filename, 'public');
            }

            Brand::create([
                'brandname' => $request->brandname,
                'slug' => $request->slug,
                'description' => $request->description,
                'thumbnail' => $filename,
                'status' => $request->has('status') ? 1 : 0,
            ]);

            return redirect()->route('ad.brand.index')
                ->with('success', 'Thêm thương hiệu thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện thất bại')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $model = Brand::findOrFail($id);
        return view('admin.brand.edit', compact('model'));
    }

    public function update(BrandRequest $request, $id)
    {
        try {
            $model = Brand::findOrFail($id);
            $filename = $model->thumbnail;

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = Str::slug($request->brandname) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('brands', $filename, 'public');

                if ($model->thumbnail && $model->thumbnail !== 'default.png') {
                    Storage::disk('public')->delete('brands/' . $model->thumbnail);
                }
            }

            $model->update([
                'brandname' => $request->brandname,
                'slug' => $request->slug,
                'description' => $request->description,
                'thumbnail' => $filename,
                'status' => $request->has('status') ? 1 : 0,
            ]);

            return redirect()->route('ad.brand.index')
                ->with('success', 'Cập nhật thương hiệu thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện thất bại')
                ->withInput();
        }
    }

    // Xóa mềm
    public function destroy($id)
    {
        $model = Brand::findOrFail($id);
        $model->delete();

        return redirect()->route('ad.brand.index')
            ->with('success', 'Đã chuyển thương hiệu vào thùng rác');
    }

    // Khôi phục
    public function restore($id)
    {
        Brand::withTrashed()->where('id', $id)->restore();

        return redirect()->route('ad.brand.trash')
            ->with('success', 'Khôi phục thương hiệu thành công');
    }

    // Xóa vĩnh viễn
    public function forceDelete($id)
    {
        $model = Brand::withTrashed()->findOrFail($id);

        if ($model->thumbnail && $model->thumbnail !== 'default.png') {
            Storage::disk('public')->delete('brands/' . $model->thumbnail);
        }

        $model->forceDelete();

        return redirect()->route('ad.brand.trash')
            ->with('success', 'Xóa vĩnh viễn thương hiệu thành công');
    }
}