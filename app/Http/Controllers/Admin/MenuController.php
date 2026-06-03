<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = Menu::with('parent')
            ->orderBy('position', 'asc')
            ->orderBy('sort_order', 'asc')
            ->paginate(10);

        return view('admin.menu.index', compact('menus'));
    }

    public function create()
    {
        $parents = Menu::whereNull('parent_id')
            ->where('status', 1)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('admin.menu.create', compact('parents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'min:2', 'max:255'],
            'link' => ['nullable', 'max:255'],
            'type' => ['required'],
            'parent_id' => ['nullable'],
            'position' => ['required'],
            'sort_order' => ['required', 'integer'],
            'status' => ['required'],
        ]);

        Menu::create([
            'name' => $request->name,
            'link' => $request->link,
            'type' => $request->type,
            'parent_id' => $request->parent_id,
            'position' => $request->position,
            'sort_order' => $request->sort_order,
            'status' => $request->status,
        ]);

        return redirect()->route('ad.menu.index')
            ->with('success', 'Thêm menu thành công');
    }

    public function edit(Menu $menu)
    {
        $parents = Menu::whereNull('parent_id')
            ->where('id', '!=', $menu->id)
            ->where('status', 1)
            ->orderBy('sort_order', 'asc')
            ->get();

        return view('admin.menu.edit', compact('menu', 'parents'));
    }

    public function update(Request $request, Menu $menu)
    {
        $request->validate([
            'name' => ['required', 'min:2', 'max:255'],
            'link' => ['nullable', 'max:255'],
            'type' => ['required'],
            'parent_id' => ['nullable'],
            'position' => ['required'],
            'sort_order' => ['required', 'integer'],
            'status' => ['required'],
        ]);

        $menu->update([
            'name' => $request->name,
            'link' => $request->link,
            'type' => $request->type,
            'parent_id' => $request->parent_id,
            'position' => $request->position,
            'sort_order' => $request->sort_order,
            'status' => $request->status,
        ]);

        return redirect()->route('ad.menu.index')
            ->with('success', 'Cập nhật menu thành công');
    }

    public function destroy(Menu $menu)
    {
        $menu->delete();

        return redirect()->route('ad.menu.index')
            ->with('success', 'Xóa menu thành công');
    }
    public function trash()
    {
        $menus = Menu::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('admin.menu.trash', compact('menus'));
    }

    public function restore($id)
    {
        $menu = Menu::onlyTrashed()->findOrFail($id);
        $menu->restore();

        return redirect()->route('ad.menu.trash')
            ->with('success', 'Khôi phục menu thành công');
    }

    public function forceDelete($id)
    {
        $menu = Menu::onlyTrashed()->findOrFail($id);
        $menu->forceDelete();

        return redirect()->route('ad.menu.trash')
            ->with('success', 'Xóa vĩnh viễn menu thành công');
    }
}
