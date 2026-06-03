@extends('client.layout.app')

@section('title', 'Trang chủ')

@section('content')
<div class="tw-home -mt-4 overflow-hidden pb-16">
    {{-- HERO --}}
    <section class="relative overflow-hidden rounded-[32px] border border-slate-200 bg-white shadow-sm">
        {{-- background decoration --}}
        <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_left,rgba(99,102,241,0.08),transparent_28%),radial-gradient(circle_at_bottom_right,rgba(236,72,153,0.08),transparent_24%)]"></div>

        <div class="relative grid items-center gap-10 px-6 py-8 md:px-10 md:py-10 lg:grid-cols-[1fr_1.05fr] lg:px-12 lg:py-12">
            {{-- Left content --}}
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-slate-100 px-4 py-2 text-sm font-bold text-slate-700">
                    <span class="flex h-7 w-7 items-center justify-center rounded-full bg-amber-400 text-slate-900">
                        <i class="fa-solid fa-bolt text-xs"></i>
                    </span>
                    New Collection 2026
                </span>

                <h1 class="mt-6 text-4xl font-black leading-tight tracking-tight text-slate-950 md:text-5xl lg:text-6xl">
                    Thời trang hiện đại
                    <span class="block bg-gradient-to-r from-indigo-600 via-fuchsia-500 to-pink-500 bg-clip-text text-transparent">
                        cho phong cách riêng
                    </span>
                </h1>

                <p class="mt-5 max-w-xl text-base leading-8 text-slate-600 md:text-lg">
                    Khám phá những outfit trẻ trung, dễ phối và phù hợp cho đi học, đi làm, dạo phố mỗi ngày.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('product.index') }}"
                        class="inline-flex items-center justify-center gap-3 rounded-full bg-slate-950 px-7 py-3.5 text-sm font-black text-white shadow-sm transition hover:-translate-y-1 hover:bg-indigo-600">
                        Khám phá ngay
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>

                    <a href="#home-sale"
                        class="inline-flex items-center justify-center gap-2 rounded-full border border-slate-300 bg-white px-7 py-3.5 text-sm font-black text-slate-800 transition hover:-translate-y-1 hover:border-indigo-300 hover:text-indigo-600">
                        Xem ưu đãi
                        <i class="fa-solid fa-tags text-pink-500"></i>
                    </a>
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <div class="rounded-2xl bg-slate-50 px-5 py-4">
                        <p class="text-2xl font-black text-slate-950">{{ $newProducts->count() }}+</p>
                        <p class="mt-1 text-xs font-semibold text-slate-500">Sản phẩm mới</p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 px-5 py-4">
                        <p class="text-2xl font-black text-slate-950">{{ $categories->count() }}</p>
                        <p class="mt-1 text-xs font-semibold text-slate-500">Danh mục</p>
                    </div>

                    <div class="rounded-2xl bg-slate-50 px-5 py-4">
                        <p class="text-2xl font-black text-slate-950">24/7</p>
                        <p class="mt-1 text-xs font-semibold text-slate-500">Hỗ trợ</p>
                    </div>
                </div>
            </div>

            {{-- Right banner --}}
            <div class="relative">
                <div class="overflow-hidden rounded-[28px] bg-slate-100 p-2">
                    @if($banners->count() > 0)
                    <div id="homeBanner" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators !bottom-3">
                            @foreach($banners as $key => $banner)
                            <button type="button"
                                data-bs-target="#homeBanner"
                                data-bs-slide-to="{{ $key }}"
                                class="{{ $key == 0 ? 'active' : '' }} !h-2 !w-8 !rounded-full !border-0"
                                aria-current="{{ $key == 0 ? 'true' : 'false' }}"
                                aria-label="Slide {{ $key + 1 }}">
                            </button>
                            @endforeach
                        </div>

                        <div class="carousel-inner rounded-[22px]">
                            @foreach($banners as $key => $banner)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                @if($banner->link)
                                <a href="{{ $banner->link }}" class="block">
                                    <img src="{{ asset('storage/banners/' . $banner->thumbnail) }}"
                                        class="aspect-[16/10] w-full rounded-[22px] object-cover"
                                        alt="{{ $banner->bannername }}">
                                </a>
                                @else
                                <img src="{{ asset('storage/banners/' . $banner->thumbnail) }}"
                                    class="aspect-[16/10] w-full rounded-[22px] object-cover"
                                    alt="{{ $banner->bannername }}">
                                @endif
                            </div>
                            @endforeach
                        </div>

                        <button class="carousel-control-prev !left-3 !top-1/2 !h-10 !w-10 !-translate-y-1/2 !rounded-full !bg-white/80"
                            type="button"
                            data-bs-target="#homeBanner"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon !h-4 !w-4"></span>
                        </button>

                        <button class="carousel-control-next !right-3 !top-1/2 !h-10 !w-10 !-translate-y-1/2 !rounded-full !bg-white/80"
                            type="button"
                            data-bs-target="#homeBanner"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon !h-4 !w-4"></span>
                        </button>
                    </div>
                    @else
                    <div class="flex aspect-[16/10] w-full items-center justify-center rounded-[22px] bg-gradient-to-br from-indigo-100 via-white to-pink-100 text-center">
                        <div>
                            <div class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-3xl bg-white shadow">
                                <i class="fa-solid fa-shirt text-4xl text-indigo-600"></i>
                            </div>
                            <h2 class="text-3xl font-black text-slate-950">Fashion Store</h2>
                            <p class="mt-2 text-slate-600">Thời trang hiện đại cho mọi phong cách</p>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- floating cards --}}
                <div class="absolute -bottom-5 left-6 right-6 hidden grid-cols-3 gap-3 lg:grid">
                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-lg">
                        <p class="text-sm font-black text-slate-900">Hot Trend</p>
                        <p class="mt-1 text-xs text-slate-500">Mẫu mới mỗi ngày</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-lg">
                        <p class="text-sm font-black text-slate-900">Easy Outfit</p>
                        <p class="mt-1 text-xs text-slate-500">Dễ phối đồ</p>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-lg">
                        <p class="text-sm font-black text-slate-900">Modern Style</p>
                        <p class="mt-1 text-xs text-slate-500">Trẻ trung, hiện đại</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SERVICES --}}
    <section class="mt-16">
        <div class="mb-8 text-center">
            <span class="text-sm font-black uppercase tracking-[0.28em] text-indigo-600">Dịch vụ</span>
            <h2 class="mt-3 text-3xl font-black text-slate-950 md:text-4xl">Mua sắm dễ dàng hơn</h2>
            <p class="mt-3 text-slate-500">Những giá trị giúp trải nghiệm mua sắm của bạn thuận tiện và an tâm hơn.</p>
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600">
                    <i class="fa-solid fa-truck-fast text-xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-950">Giao hàng nhanh</h3>
                <p class="mt-3 text-sm leading-7 text-slate-500">
                    Đóng gói cẩn thận và cập nhật đơn hàng nhanh chóng.
                </p>
            </div>

            <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-pink-100 text-pink-600">
                    <i class="fa-solid fa-rotate-left text-xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-950">Đổi trả dễ dàng</h3>
                <p class="mt-3 text-sm leading-7 text-slate-500">
                    Hỗ trợ đổi trả rõ ràng để bạn yên tâm mua sắm hơn.
                </p>
            </div>

            <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600">
                    <i class="fa-solid fa-shield-heart text-xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-950">Chất lượng chọn lọc</h3>
                <p class="mt-3 text-sm leading-7 text-slate-500">
                    Sản phẩm được chọn lọc kỹ, phù hợp với nhiều phong cách.
                </p>
            </div>

            <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                <div class="mb-5 flex h-14 w-14 items-center justify-center rounded-2xl bg-amber-100 text-amber-600">
                    <i class="fa-solid fa-headset text-xl"></i>
                </div>
                <h3 class="text-xl font-black text-slate-950">Tư vấn 24/7</h3>
                <p class="mt-3 text-sm leading-7 text-slate-500">
                    Luôn sẵn sàng hỗ trợ chọn size và tư vấn mua hàng.
                </p>
            </div>
        </div>
    </section>

    {{-- CATEGORIES --}}
    <section class="mt-16">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-sm font-black uppercase tracking-[0.28em] text-indigo-600">Danh mục</span>
                <h2 class="mt-3 text-3xl font-black text-slate-950 md:text-5xl">Mua sắm theo phong cách</h2>
                <p class="mt-3 text-slate-500">Chọn nhanh danh mục phù hợp với outfit của bạn.</p>
            </div>

            <a href="{{ route('product.index') }}"
                class="inline-flex items-center gap-2 rounded-full bg-slate-950 px-6 py-3 text-sm font-black text-white transition hover:-translate-y-1 hover:bg-indigo-600">
                Xem tất cả
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-2 gap-5 md:grid-cols-4">
            @foreach($categories as $category)
            <a href="{{ route('product.category', $category->slug) }}"
                class="group relative overflow-hidden rounded-[30px] bg-slate-950 shadow-lg transition hover:-translate-y-2 hover:shadow-2xl">
                @if($category->thumbnail)
                <img src="{{ asset('storage/categories/' . $category->thumbnail) }}"
                    class="h-52 w-full object-cover opacity-80 transition duration-500 group-hover:scale-110 group-hover:opacity-100"
                    alt="{{ $category->catename }}">
                @else
                <div class="h-52 w-full bg-gradient-to-br from-indigo-500 via-fuchsia-500 to-pink-500"></div>
                @endif

                <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/30 to-transparent"></div>

                <div class="absolute inset-x-0 bottom-0 p-5">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="mb-1 text-xs font-bold uppercase tracking-widest text-white/60">Collection</p>
                            <h3 class="mb-0 text-lg font-black text-white">{{ $category->catename }}</h3>
                        </div>

                        <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-white text-slate-950 transition group-hover:rotate-[-20deg] group-hover:bg-pink-500 group-hover:text-white">
                            <i class="fa-solid fa-arrow-right text-sm"></i>
                        </span>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </section>

    {{-- NEW PRODUCTS --}}
    <section class="mt-20">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-black uppercase tracking-[0.35em] text-slate-400">
                    New Arrivals
                </span>

                <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 md:text-5xl">
                    Sản phẩm mới
                </h2>

                <p class="mt-3 max-w-xl text-base leading-7 text-slate-500">
                    Những thiết kế mới nhất, dễ mặc và phù hợp với phong cách hằng ngày.
                </p>
            </div>

            <a href="{{ route('product.index') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-slate-950 transition hover:text-indigo-600 !no-underline">
                Xem tất cả
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid gap-x-7 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($newProducts as $item)
            <x-client.product :product="$item" />
            @endforeach
        </div>
    </section>

    {{-- SALE CTA --}}
    <section id="home-sale" class="mt-20">
        <div class="relative overflow-hidden rounded-[32px] border border-slate-200 bg-[#f7f1e8]">
            {{-- Decorative background --}}
            <div class="absolute -right-24 -top-24 h-72 w-72 rounded-full bg-white/70 blur-3xl"></div>
            <div class="absolute -bottom-28 left-1/3 h-72 w-72 rounded-full bg-amber-200/50 blur-3xl"></div>

            <div class="relative grid gap-8 p-6 md:grid-cols-[1fr_360px] md:items-center md:p-10 lg:p-12">
                {{-- Left content --}}
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-xs font-black uppercase tracking-[0.22em] text-slate-800 shadow-sm">
                        <i class="fa-solid fa-fire text-rose-500"></i>
                        Flash Sale
                    </span>

                    <h2 class="mt-6 max-w-3xl text-3xl font-black leading-tight tracking-tight text-slate-950 md:text-5xl">
                        Ưu đãi thời trang
                        <span class="block text-rose-600">
                            dành riêng cho hôm nay
                        </span>
                    </h2>

                    <p class="mt-4 max-w-2xl text-base leading-8 text-slate-600">
                        Làm mới outfit với những sản phẩm đang có mức giá tốt. Số lượng ưu đãi có hạn, chọn nhanh trước khi hết hàng.
                    </p>

                    <div class="mt-7 flex flex-wrap items-center gap-4">
                        <a href="{{ route('product.index') }}"
                            class="inline-flex items-center justify-center gap-3 rounded-full bg-slate-950 px-7 py-3.5 text-sm font-black text-white transition hover:-translate-y-1 hover:bg-rose-600 !no-underline">
                            Mua ngay
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>

                        <a href="#"
                            class="inline-flex items-center justify-center gap-2 text-sm font-bold text-slate-700 transition hover:text-rose-600 !no-underline">
                            Xem sản phẩm giảm giá
                            <i class="fa-solid fa-percent text-xs"></i>
                        </a>
                    </div>
                </div>

                {{-- Right sale card --}}
                <div class="relative">
                    <div class="rounded-[28px] bg-white p-5 shadow-xl shadow-slate-300/40">
                        <div class="rounded-[24px] border border-dashed border-rose-300 bg-rose-50 p-6 text-center">
                            <p class="mb-2 text-sm font-black uppercase tracking-[0.25em] text-rose-500">
                                Sale up to
                            </p>

                            <div class="text-6xl font-black tracking-tight text-slate-950">
                                50<span class="text-3xl text-rose-600">%</span>
                            </div>

                            <p class="mt-3 text-sm leading-6 text-slate-500">
                                Áp dụng cho các sản phẩm được chọn trong chương trình hôm nay.
                            </p>
                        </div>
                    </div>

                    <div class="absolute -right-4 -top-4 hidden h-20 w-20 items-center justify-center rounded-full bg-slate-950 text-sm font-black text-white shadow-xl md:flex">
                        HOT
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SALE PRODUCTS --}}
    <section class="mt-20">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-black uppercase tracking-[0.35em] text-rose-500">
                    Sale Off
                </span>

                <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 md:text-5xl">
                    Sản phẩm giảm giá
                </h2>

                <p class="mt-3 max-w-xl text-base leading-7 text-slate-500">
                    Những ưu đãi nổi bật hôm nay, chọn nhanh trước khi hết hàng.
                </p>
            </div>

            <a href="{{ route('product.index') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-slate-950 transition hover:text-rose-600 !no-underline">
                Xem tất cả
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        @if($saleProducts->count() > 0)
        <div class="grid gap-x-7 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($saleProducts as $item)
            <x-client.product :product="$item" />
            @endforeach
        </div>
        @else
        <div class="rounded-[28px] border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">
            <i class="fa-regular fa-face-smile mb-4 text-5xl text-slate-300"></i>
            <p class="mb-0 font-bold">Hiện chưa có sản phẩm giảm giá.</p>
        </div>
        @endif
    </section>

    {{-- BEST SELLERS --}}
    <section class="mt-20">
        <div class="mb-10 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-xs font-black uppercase tracking-[0.35em] text-slate-400">
                    Best Sellers
                </span>

                <h2 class="mt-3 text-3xl font-black tracking-tight text-slate-950 md:text-5xl">
                    Được khách hàng yêu thích
                </h2>

                <p class="mt-3 max-w-xl text-base leading-7 text-slate-500">
                    Những sản phẩm nổi bật, dễ mặc và được lựa chọn nhiều nhất.
                </p>
            </div>

            <a href="{{ route('product.index') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-slate-950 transition hover:text-indigo-600 !no-underline">
                Xem tất cả
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid gap-x-7 gap-y-10 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($bestSellerProducts as $item)
            <x-client.product :product="$item" />
            @endforeach
        </div>
    </section>

    {{-- POSTS --}}
    <section class="mt-16">
        <div class="mb-8 flex flex-wrap items-end justify-between gap-4">
            <div>
                <span class="text-sm font-black uppercase tracking-[0.28em] text-indigo-600">Blog</span>
                <h2 class="mt-3 text-3xl font-black text-slate-950 md:text-5xl">Gợi ý phối đồ mới nhất</h2>
                <p class="mt-3 text-slate-500">Cập nhật xu hướng và mẹo phối đồ hằng ngày.</p>
            </div>

            <a href="{{ route('client.post.index') }}"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-6 py-3 text-sm font-black text-slate-800 shadow-sm transition hover:-translate-y-1 hover:border-indigo-200 hover:text-indigo-600">
                Xem tất cả
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-4">
            @forelse ($posts as $post)
            <article class="group overflow-hidden rounded-[30px] border border-slate-200 bg-white shadow-sm transition hover:-translate-y-2 hover:shadow-2xl">
                <a href="{{ route('client.post.show', $post->slug) }}" class="block overflow-hidden">
                    <img src="{{ asset('storage/posts/' . $post->image) }}"
                        class="h-56 w-full object-cover transition duration-500 group-hover:scale-110"
                        alt="{{ $post->title }}">
                </a>

                <div class="p-5">
                    @if ($post->topic)
                    <span class="mb-3 inline-flex rounded-full bg-indigo-100 px-3 py-1 text-xs font-black text-indigo-600">
                        {{ $post->topic->name }}
                    </span>
                    @endif

                    <h3 class="line-clamp-2 text-lg font-black leading-snug text-slate-950">
                        <a href="{{ route('client.post.show', $post->slug) }}" class="transition hover:text-indigo-600">
                            {{ $post->title }}
                        </a>
                    </h3>

                    <p class="mt-3 line-clamp-3 text-sm leading-6 text-slate-500">
                        {{ Str::limit(strip_tags($post->content), 95) }}
                    </p>

                    <a href="{{ route('client.post.show', $post->slug) }}"
                        class="mt-5 inline-flex items-center gap-2 text-sm font-black text-indigo-600 hover:text-indigo-800">
                        Đọc tiếp
                        <i class="fa-solid fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </article>
            @empty
            <div class="rounded-[30px] border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500 md:col-span-2 lg:col-span-4">
                <p class="mb-0 font-bold">Chưa có bài viết nào.</p>
            </div>
            @endforelse
        </div>
    </section>
</div>
@endsection