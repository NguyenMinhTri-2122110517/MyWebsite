<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index()
    {
        $list = Post::with('user')->orderBy('title', 'asc')->paginate(5);
        return view('admin.post.index', compact('list'));
    }

    public function trash()
    {
        $list = Post::onlyTrashed()->with('user')->orderBy('title', 'asc')->paginate(5);
        return view('admin.post.trash', compact('list'));
    }

    public function create()
    {
        $users = User::select('id', 'fullname')
            ->orderBy('fullname', 'asc')
            ->get();

        return view('admin.post.create', compact('users'));
    }

    public function store(PostRequest $request)
    {
        try {
            $filename = 'default.png';

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = Str::slug($request->title) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('posts', $filename, 'public');
            }

            Post::create([
                'title' => $request->title,
                'slug' => Str::slug($request->title),
                'userid' => $request->userid,
                'image' => $filename,
                'content' => $request->content,
                'status' => $request->has('status') ? 1 : 0,
            ]);

            return redirect()->route('ad.post.index')->with('success', 'Thêm bài viết thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện thêm bài viết thất bại')
                ->withInput();
        }
    }

    public function edit($id)
    {
        $model = Post::findOrFail($id);

        $users = User::select('id', 'fullname')
            ->orderBy('fullname', 'asc')
            ->get();

        return view('admin.post.edit', compact('model', 'users'));
    }

    public function update(PostRequest $request, $id)
    {
        try {
            $post = Post::findOrFail($id);
            $filename = $post->image;

            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = Str::slug($request->title) . '-' . time() . '.' . $file->getClientOriginalExtension();
                $file->storeAs('posts', $filename, 'public');

                if ($post->image && $post->image !== 'default.png') {
                    Storage::disk('public')->delete('posts/' . $post->image);
                }
            }

            $post->title = $request->title;
            $post->slug = Str::slug($request->title);
            $post->userid = $request->userid;
            $post->image = $filename;
            $post->content = $request->content;
            $post->status = $request->has('status') ? 1 : 0;
            $post->save();

            return redirect()->route('ad.post.index')->with('success', 'Cập nhật bài viết thành công');
        } catch (QueryException $e) {
            return back()
                ->with('message', 'Lỗi DB: thực hiện cập nhật bài viết thất bại')
                ->withInput();
        }
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();

        return redirect()->route('ad.post.index')->with('success', 'Đã chuyển bài viết vào thùng rác');
    }

    public function restore($id)
    {
        Post::withTrashed()->where('id', $id)->restore();

        return redirect()->route('ad.post.trash')->with('success', 'Khôi phục bài viết thành công');
    }

    public function forceDelete($id)
    {
        $post = Post::withTrashed()->findOrFail($id);

        if ($post->image && $post->image !== 'default.png') {
            Storage::disk('public')->delete('posts/' . $post->image);
        }

        $post->forceDelete();

        return redirect()->route('ad.post.trash')->with('success', 'Xóa vĩnh viễn bài viết thành công');
    }
}