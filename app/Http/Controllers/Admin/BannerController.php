<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\BannerRequest;
use App\Models\Banner;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {
        $list = Banner::orderBy('sort_order', 'asc')
            ->orderBy('bannername', 'asc')
            ->paginate(5);

        return view('admin.banner.index', compact('list'));
    }

    public function trash()
    {
        $list = Banner::onlyTrashed()
            ->orderBy('sort_order', 'asc')
            ->orderBy('bannername', 'asc')
            ->paginate(5);

        return view('admin.banner.trash', compact('list'));
    }

    public function create()
    {
        return view('admin.banner.create');
    }

    public function store(BannerRequest $request)
    {
        try {
            $filename = 'default.png';

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = Str::slug($request->bannername) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('banners', $filename, 'public');
            }

            Banner::create([
                'bannername' => $request->bannername,
                'slug' => $request->slug,
                'thumbnail' => $filename,
                'link' => $request->link,
                'position' => $request->position,
                'sort_order' => $request->sort_order,
                'description' => $request->description,
                'status' => $request->has('status') ? 1 : 0,
            ]);

            return redirect()->route('ad.banner.index')
                ->with('success', 'Thêm banner thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện thất bại')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $model = Banner::findOrFail($id);
        return view('admin.banner.edit', compact('model'));
    }

    public function update(BannerRequest $request, $id)
    {
        try {
            $model = Banner::findOrFail($id);
            $filename = $model->thumbnail;

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = Str::slug($request->bannername) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('banners', $filename, 'public');

                if ($model->thumbnail && $model->thumbnail !== 'default.png') {
                    Storage::disk('public')->delete('banners/' . $model->thumbnail);
                }
            }

            $model->update([
                'bannername' => $request->bannername,
                'slug' => $request->slug,
                'thumbnail' => $filename,
                'link' => $request->link,
                'position' => $request->position,
                'sort_order' => $request->sort_order,
                'description' => $request->description,
                'status' => $request->has('status') ? 1 : 0,
            ]);

            return redirect()->route('ad.banner.index')
                ->with('success', 'Cập nhật banner thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện thất bại')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $model = Banner::findOrFail($id);
        $model->delete();

        return redirect()->route('ad.banner.index')
            ->with('success', 'Đã chuyển banner vào thùng rác');
    }

    public function restore($id)
    {
        Banner::withTrashed()->where('id', $id)->restore();

        return redirect()->route('ad.banner.trash')
            ->with('success', 'Khôi phục banner thành công');
    }

    public function forceDelete($id)
    {
        $model = Banner::withTrashed()->findOrFail($id);

        if ($model->thumbnail && $model->thumbnail !== 'default.png') {
            Storage::disk('public')->delete('banners/' . $model->thumbnail);
        }

        $model->forceDelete();

        return redirect()->route('ad.banner.trash')
            ->with('success', 'Xóa vĩnh viễn banner thành công');
    }
}