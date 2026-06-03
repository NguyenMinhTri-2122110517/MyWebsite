<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Topic;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TopicController extends Controller
{
    public function index()
    {
        $topics = Topic::orderBy('created_at', 'desc')->paginate(10);

        return view('admin.topic.index', compact('topics'));
    }

    public function create()
    {
        return view('admin.topic.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'min:2', 'max:255'],
            'slug' => ['nullable', 'max:255', 'unique:topics,slug'],
            'description' => ['nullable'],
            'status' => ['required'],
        ]);

        Topic::create([
            'name' => $request->name,
            'slug' => $request->slug ? Str::slug($request->slug) : Str::slug($request->name),
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('ad.topic.index')
            ->with('success', 'Thêm chủ đề thành công');
    }

    public function edit(Topic $topic)
    {
        return view('admin.topic.edit', compact('topic'));
    }

    public function update(Request $request, Topic $topic)
    {
        $request->validate([
            'name' => ['required', 'min:2', 'max:255'],
            'slug' => ['nullable', 'max:255', 'unique:topics,slug,' . $topic->id],
            'description' => ['nullable'],
            'status' => ['required'],
        ]);

        $topic->update([
            'name' => $request->name,
            'slug' => $request->slug ? Str::slug($request->slug) : Str::slug($request->name),
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('ad.topic.index')
            ->with('success', 'Cập nhật chủ đề thành công');
    }

    public function destroy(Topic $topic)
    {
        $topic->delete();

        return redirect()->route('ad.topic.index')
            ->with('success', 'Xóa chủ đề thành công');
    }
    public function trash()
    {
        $topics = Topic::onlyTrashed()
            ->orderBy('deleted_at', 'desc')
            ->paginate(10);

        return view('admin.topic.trash', compact('topics'));
    }

    public function restore($id)
    {
        $topic = Topic::onlyTrashed()->findOrFail($id);
        $topic->restore();

        return redirect()->route('ad.topic.trash')
            ->with('success', 'Khôi phục chủ đề thành công');
    }

    public function forceDelete($id)
    {
        $topic = Topic::onlyTrashed()->findOrFail($id);
        $topic->forceDelete();

        return redirect()->route('ad.topic.trash')
            ->with('success', 'Xóa vĩnh viễn chủ đề thành công');
    }
}
