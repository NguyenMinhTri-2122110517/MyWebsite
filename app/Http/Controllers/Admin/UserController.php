<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UserRequest;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserController extends Controller
{
    public function index()
    {
        $list = User::orderBy('fullname')->paginate(5);
        return view('admin.user.index', compact('list'));
    }

    public function trash()
    {
        $list = User::onlyTrashed()->orderBy('fullname')->paginate(5);
        return view('admin.user.trash', compact('list'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(UserRequest $request)
    {
        try {
            $filename = 'default.png';

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = Str::slug($request->username) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('users', $filename, 'public');
            }

            User::create([
                'username' => $request->username,
                'fullname' => $request->fullname,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'role' => $request->role,
                'thumbnail' => $filename,
            ]);

            return redirect()->route('ad.user.index')->with('success', 'Thêm người dùng thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện thêm user thất bại')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $model = User::findOrFail($id);
        return view('admin.user.edit', compact('model'));
    }

    public function update(UserRequest $request, $id)
    {
        try {
            $model = User::findOrFail($id);

            $data = [
                'username' => $request->username,
                'fullname' => $request->fullname,
                'email' => $request->email,
                'role' => $request->role
            ];

            if (!empty($request->password)) {
                $data['password'] = bcrypt($request->password);
            }

            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');
                $filename = Str::slug($request->username) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('users', $filename, 'public');

                if ($model->thumbnail && $model->thumbnail !== 'default.png') {
                    Storage::disk('public')->delete('users/' . $model->thumbnail);
                }

                $data['thumbnail'] = $filename;
            }

            $model->update($data);

            return redirect()->route('ad.user.index')->with('success', 'Cập nhật người dùng thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện cập nhật user thất bại')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $model = User::findOrFail($id);
        $model->delete();

        return redirect()->route('ad.user.index')->with('success', 'Đã chuyển người dùng vào thùng rác');
    }

    public function restore($id)
    {
        User::withTrashed()->where('id', $id)->restore();

        return redirect()->route('ad.user.trash')->with('success', 'Khôi phục người dùng thành công');
    }

    public function forceDelete($id)
    {
        $model = User::withTrashed()->findOrFail($id);

        if ($model->thumbnail && $model->thumbnail !== 'default.png') {
            Storage::disk('public')->delete('users/' . $model->thumbnail);
        }

        $model->forceDelete();

        return redirect()->route('ad.user.trash')->with('success', 'Xóa vĩnh viễn người dùng thành công');
    }
}