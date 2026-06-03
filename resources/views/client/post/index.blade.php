@extends('client.layout.app')

@section('title', 'Tất cả bài viết')

@section('content')
<div class="bg-[#f5f5f5] min-h-screen">
    <main class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-7">
        <nav class="flex items-center gap-2 text-[12px] text-[#8c8c8c] mb-4">
            <a href="{{ url('/') }}" class="hover:text-black transition-colors">Trang chủ</a>
            <span>/</span>
            <span>Blog</span>
            <span>/</span>
            <span class="text-[#4b4b4b] font-medium">Tất cả bài viết</span>
        </nav>

        <section class="mb-6 rounded-2xl bg-[#efefef] overflow-hidden border border-[#e8e8e8]">
            <div class="grid lg:grid-cols-[1.2fr_1fr] items-center">
                <div class="px-6 py-8 lg:px-8">
                    <h1 class="text-[46px] leading-none font-bold text-[#1a1a1a]">Tất cả bài viết</h1>
                    <p class="mt-4 text-[14px] text-[#5d5d5d] max-w-[620px]">
                        Cập nhật xu hướng thời trang mới nhất, mẹo phối đồ và những câu chuyện truyền cảm hứng từ thế giới thời trang.
                    </p>
                </div>
                <div class="relative h-full min-h-[120px] hidden lg:block">
                    <div class="absolute inset-0 bg-[linear-gradient(120deg,#efe8dc_0%,#f3eee4_40%,#ede7de_100%)]"></div>
                    <div class="absolute left-8 right-8 top-1/2 -translate-y-1/2">
                        <div class="h-[2px] w-full bg-[#9f9586]"></div>
                        <div class="mt-5 flex items-end justify-between text-[#c2b8aa] text-5xl">
                            <span>◐</span><span>◓</span><span>◑</span><span>◒</span><span>◐</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="grid grid-cols-12 gap-5 items-start">
            <aside class="col-span-12 xl:col-span-3 space-y-3.5">
                <form action="{{ route('client.post.index') }}" method="GET" class="bg-white border border-[#e8e8e8] rounded-xl p-4">
                    <h3 class="text-[26px] font-bold text-[#1f1f1f] mb-3">Danh mục</h3>
                    <div class="space-y-2.5 text-[14px]">
                        <label class="flex items-center justify-between cursor-pointer text-[#2f2f2f]">
                            <span class="inline-flex items-center gap-2">
                                <input type="radio" name="topic_id" value="" {{ !$topicId ? 'checked' : '' }} class="w-[14px] h-[14px] border-[#cdcdcd] text-black focus:ring-black">
                                <span>Tất cả bài viết</span>
                            </span>
                            <span class="text-[#7d7d7d]">{{ $posts->total() }}</span>
                        </label>
                        @foreach($topics as $topic)
                            <label class="flex items-center justify-between cursor-pointer text-[#3f3f3f]">
                                <span class="inline-flex items-center gap-2">
                                    <input type="radio" name="topic_id" value="{{ $topic->id }}" {{ (int) $topicId === $topic->id ? 'checked' : '' }} class="w-[14px] h-[14px] border-[#cdcdcd] text-black focus:ring-black">
                                    <span>{{ $topic->name }}</span>
                                </span>
                                <span class="text-[#8b8b8b]">{{ $topic->posts_count }}</span>
                            </label>
                        @endforeach
                    </div>
                    <input type="hidden" name="sort" value="{{ $sort }}">
                </form>

                <div class="bg-white border border-[#e8e8e8] rounded-xl p-4">
                    <h3 class="text-[22px] font-bold text-[#1f1f1f] mb-2">Bộ lọc</h3>
                    <p class="text-[12px] text-[#8b8b8b] mb-3">Chủ đề nổi bật</p>
                    <div class="space-y-2 text-[14px] text-[#444]">
                        <label class="flex items-center justify-between"><span>Xuân - Hè 2024</span><span class="text-[#8b8b8b]">6</span></label>
                        <label class="flex items-center justify-between"><span>Thu - Đông 2024</span><span class="text-[#8b8b8b]">7</span></label>
                        <label class="flex items-center justify-between"><span>Minimalism</span><span class="text-[#8b8b8b]">5</span></label>
                        <label class="flex items-center justify-between"><span>Street Style</span><span class="text-[#8b8b8b]">8</span></label>
                        <label class="flex items-center justify-between"><span>Sustainable Fashion</span><span class="text-[#8b8b8b]">4</span></label>
                    </div>
                    <p class="text-[12px] text-[#8b8b8b] mt-4 mb-2">Khoảng giá</p>
                    <div class="space-y-2 text-[14px] text-[#444]">
                        <label class="flex items-center justify-between"><span>Dưới 500K</span><span class="text-[#8b8b8b]">6</span></label>
                        <label class="flex items-center justify-between"><span>500K - 1M</span><span class="text-[#8b8b8b]">10</span></label>
                        <label class="flex items-center justify-between"><span>Trên 1M</span><span class="text-[#8b8b8b]">8</span></label>
                    </div>
                </div>
            </aside>

            <section class="col-span-12 xl:col-span-9">
                <form id="blog-sort-form" action="{{ route('client.post.index') }}" method="GET" class="flex items-center justify-between mb-4">
                    <p class="text-[14px] text-[#666]">
                        Hiển thị {{ $posts->firstItem() ?? 0 }}-{{ $posts->lastItem() ?? 0 }} trong {{ $posts->total() }} bài viết
                    </p>
                    <div class="flex items-center gap-2">
                        <label class="text-[13px] text-[#6f6f6f]">Sắp xếp:</label>
                        <select name="sort" class="h-9 min-w-[170px] rounded-md border border-[#dddddd] bg-white px-3 text-[13px] text-[#505050] focus:ring-0 focus:border-black">
                            <option value="newest" {{ $sort === 'newest' ? 'selected' : '' }}>Mới nhất</option>
                            <option value="oldest" {{ $sort === 'oldest' ? 'selected' : '' }}>Cũ nhất</option>
                            <option value="title_asc" {{ $sort === 'title_asc' ? 'selected' : '' }}>Tiêu đề A-Z</option>
                            <option value="title_desc" {{ $sort === 'title_desc' ? 'selected' : '' }}>Tiêu đề Z-A</option>
                        </select>
                    </div>
                    @if($topicId)
                        <input type="hidden" name="topic_id" value="{{ $topicId }}">
                    @endif
                </form>

                @if($posts->count())
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
                        @foreach ($posts as $post)
                            @php
                                $minutes = max(3, (int) ceil(str_word_count(strip_tags($post->content ?? '')) / 180));
                            @endphp
                            <article class="rounded-xl border border-[#e7e7e7] bg-white overflow-hidden">
                                <a href="{{ route('client.post.show', $post->slug) }}" class="block relative">
                                    <img src="{{ asset('storage/posts/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-[168px] object-cover">
                                    @if($post->topic)
                                        <span class="absolute top-3 left-3 bg-[#f4efe8] text-[#6a5a45] text-[11px] px-2 py-1 rounded-md">
                                            {{ $post->topic->name }}
                                        </span>
                                    @endif
                                </a>
                                <div class="p-3.5">
                                    <div class="flex items-center justify-between text-[12px] text-[#8b8b8b]">
                                        <span>{{ $post->created_at->translatedFormat('j \T\há\n\g n, Y') }}</span>
                                        <span>{{ $minutes }} phút đọc</span>
                                    </div>
                                    <h3 class="mt-2 text-[28px] leading-7 font-semibold text-[#1f1f1f] min-h-[56px]">
                                        <a href="{{ route('client.post.show', $post->slug) }}" class="hover:text-black">
                                            {{ \Illuminate\Support\Str::limit($post->title, 56) }}
                                        </a>
                                    </h3>
                                    <p class="mt-2 text-[14px] leading-6 text-[#686868] min-h-[84px]">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($post->content), 110) }}
                                    </p>
                                    <a href="{{ route('client.post.show', $post->slug) }}" class="mt-3 inline-flex items-center gap-2 text-[14px] font-semibold text-[#252525]">
                                        Đọc thêm <span aria-hidden="true">→</span>
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    @if($posts->lastPage() > 1)
                        <nav class="mt-5 flex items-center justify-center gap-2 text-[12px]">
                            @if($posts->onFirstPage())
                                <span class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-[#ececec] text-[#c4c4c4]">&lsaquo;</span>
                            @else
                                <a href="{{ $posts->previousPageUrl() }}" class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-[#ececec] text-[#666] hover:border-black">&lsaquo;</a>
                            @endif

                            @foreach($posts->getUrlRange(1, $posts->lastPage()) as $page => $url)
                                @if($page === $posts->currentPage())
                                    <span class="w-8 h-8 inline-flex items-center justify-center rounded-md bg-[#171717] text-white">{{ $page }}</span>
                                @elseif($page <= 3 || $page >= $posts->lastPage() - 1)
                                    <a href="{{ $url }}" class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-[#ececec] text-[#666] hover:border-black">{{ $page }}</a>
                                @elseif($page === 4)
                                    <span class="px-1 text-[#9a9a9a]">...</span>
                                @endif
                            @endforeach

                            @if($posts->hasMorePages())
                                <a href="{{ $posts->nextPageUrl() }}" class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-[#ececec] text-[#666] hover:border-black">&rsaquo;</a>
                            @else
                                <span class="w-8 h-8 inline-flex items-center justify-center rounded-md border border-[#ececec] text-[#c4c4c4]">&rsaquo;</span>
                            @endif
                        </nav>
                    @endif
                @else
                    <div class="rounded-xl border border-dashed border-[#dddddd] bg-white py-16 text-center">
                        <p class="text-[#777]">Không có bài viết nào phù hợp bộ lọc.</p>
                    </div>
                @endif
            </section>
        </div>
    </div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sortForm = document.getElementById('blog-sort-form');
    const sortSelect = sortForm?.querySelector('select[name="sort"]');
    if (sortSelect) {
        sortSelect.addEventListener('change', function () {
            sortForm.submit();
        });
    }

    document.querySelectorAll('input[name="topic_id"]').forEach((input) => {
        input.addEventListener('change', function () {
            input.closest('form')?.submit();
        });
    });
});
</script>
@endsection