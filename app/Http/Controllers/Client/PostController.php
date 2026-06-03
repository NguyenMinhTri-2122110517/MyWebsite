<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Topic;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request)
    {
        $topicId = $request->integer('topic_id');
        $sort = $request->input('sort', 'newest');

        $query = Post::with('topic')
            ->where('status', 1)
            ->when($topicId, function ($q) use ($topicId) {
                $q->where('topic_id', $topicId);
            });

        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'title_asc':
                $query->orderBy('title', 'asc');
                break;
            case 'title_desc':
                $query->orderBy('title', 'desc');
                break;
            default:
                $query->latest();
                break;
        }

        $posts = $query->paginate(9)->withQueryString();

        $topics = Topic::where('status', 1)
            ->withCount(['posts' => function ($q) {
                $q->where('status', 1);
            }])
            ->orderBy('name')
            ->get();

        return view('client.post.index', compact('posts', 'topics', 'topicId', 'sort'));
    }

    public function show($slug)
    {
        $post = Post::with(['topic', 'user'])
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $relatedPosts = Post::where('status', 1)
            ->where('id', '!=', $post->id)
            ->where('topic_id', $post->topic_id)
            ->latest()
            ->limit(4)
            ->get();

        return view('client.post.show', compact('post', 'relatedPosts'));
    }
}