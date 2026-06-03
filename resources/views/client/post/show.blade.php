@extends('client.layout.app')

@section('title', $post->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            @if ($post->topic)
                <span class="badge bg-danger mb-3">
                    {{ $post->topic->name }}
                </span>
            @endif

            <h1 class="fw-bold mb-3">{{ $post->title }}</h1>

            <p class="text-muted">
                Ngày đăng: {{ $post->created_at->format('d/m/Y') }}
                @if ($post->user)
                    | Tác giả: {{ $post->user->fullname }}
                @endif
            </p>

            <img
                src="{{ asset('storage/posts/' . $post->image) }}"
                alt="{{ $post->title }}"
                class="img-fluid rounded mb-4"
            >

            <div class="post-content">
                {!! nl2br(e($post->content)) !!}
            </div>
        </div>

        <div class="col-lg-4">
            <h4 class="fw-bold mb-3">Bài viết liên quan</h4>

            @foreach ($relatedPosts as $item)
                <div class="mb-3 border-bottom pb-3">
                    <a href="{{ route('client.post.show', $item->slug) }}"
                       class="text-dark text-decoration-none fw-semibold">
                        {{ $item->title }}
                    </a>
                    <div class="text-muted small">
                        {{ $item->created_at->format('d/m/Y') }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection