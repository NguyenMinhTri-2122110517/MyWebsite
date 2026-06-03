<div class="bg-white border border-[#ececec] rounded-2xl p-4 md:p-5">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
        <div>
            <h1 class="text-[33px] leading-none font-bold text-[#1a1a1a]">Tất cả sản phẩm</h1>
            <p class="text-[12px] text-[#6e6e6e] mt-2">Khám phá các thiết kế thời trang nam & nữ mới nhất từ MYSHOP.</p>
            <p class="text-[12px] text-[#8a8a8a] mt-1">Hiển thị {{ $products->firstItem() ?? 0 }}-{{ $products->lastItem() ?? 0 }} trong tổng số {{ $products->total() }} sản phẩm</p>
        </div>
        <div class="flex items-center gap-2">
            <label class="text-[12px] text-[#666]">Sắp xếp:</label>
            <select name="sort" class="h-9 min-w-[160px] border border-[#e1e1e1] bg-white rounded-md px-3 text-[12px] text-[#4a4a4a] focus:ring-0 focus:border-black">
                <option value="newest" {{ request('sort', 'newest') === 'newest' ? 'selected' : '' }}>Mới nhất</option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Tên A-Z</option>
                <option value="name_desc" {{ request('sort') === 'name_desc' ? 'selected' : '' }}>Tên Z-A</option>
            </select>
            <button type="button" class="w-9 h-9 rounded-md border border-[#e1e1e1] text-[13px] text-[#777]">
                <i class="fa-solid fa-border-all"></i>
            </button>
            <button type="button" class="w-9 h-9 rounded-md border border-[#e1e1e1] text-[13px] text-[#777]">
                <i class="fa-solid fa-list"></i>
            </button>
        </div>
    </div>

    @if($products->count() > 0)
        <div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            @foreach($products as $index => $product)
                @php
                    $hasDiscount = !empty($product->discount_price) && $product->discount_price < $product->price;
                    $finalPrice = $hasDiscount ? $product->discount_price : $product->price;
                    $discountPercent = $hasDiscount ? round((($product->price - $product->discount_price) / $product->price) * 100) : 0;
                    $image = $product->image ? asset('storage/products/' . $product->image) : asset('images/no-image.png');
                @endphp

                <article class="group rounded-xl border border-[#ececec] overflow-hidden bg-white relative">
                    <div class="absolute top-2.5 left-2.5 z-10 flex gap-1.5">
                        @if($index < 2)
                            <span class="bg-[#111] text-white text-[10px] font-semibold px-2 py-[2px] rounded">NEW</span>
                        @endif
                        @if($hasDiscount)
                            <span class="bg-[#ec3a3a] text-white text-[10px] font-semibold px-2 py-[2px] rounded">-{{ $discountPercent }}%</span>
                        @endif
                    </div>
                    <button type="button" class="absolute top-2.5 right-2.5 z-10 w-7 h-7 rounded-full bg-white/90 text-[#8f8f8f] border border-[#ececec] text-[12px]">
                        <i class="fa-regular fa-heart"></i>
                    </button>

                    <a href="{{ route('product.show', $product->slug) }}" class="block bg-[#f4f4f4] aspect-[4/5] overflow-hidden">
                        <img src="{{ $image }}" alt="{{ $product->proname }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                    </a>

                    <div class="p-2.5">
                        <h3 class="text-[13px] leading-5 min-h-[40px] text-[#1f1f1f]">
                            <a href="{{ route('product.show', $product->slug) }}">{{ $product->proname }}</a>
                        </h3>

                        <div class="flex items-end justify-between mt-1.5">
                            <div>
                                <p class="text-[21px] font-bold leading-none text-[#1c1c1c]">{{ number_format($finalPrice, 0, ',', '.') }}đ</p>
                                @if($hasDiscount)
                                    <p class="text-[11px] text-[#9b9b9b] line-through mt-1">{{ number_format($product->price, 0, ',', '.') }}đ</p>
                                @endif
                            </div>
                            <div class="text-[11px] text-[#686868] flex items-center gap-1">
                                <i class="fa-solid fa-star text-[#f0b300] text-[10px]"></i>
                                <span>4.8</span>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        @if($products->lastPage() > 1)
            <nav class="mt-6 flex items-center justify-center gap-2 text-[12px]">
                @if($products->onFirstPage())
                    <span class="w-8 h-8 rounded-md border border-[#e5e5e5] text-[#bbb] inline-flex items-center justify-center">&lsaquo;</span>
                @else
                    <a href="{{ $products->previousPageUrl() }}" class="w-8 h-8 rounded-md border border-[#e5e5e5] text-[#555] inline-flex items-center justify-center hover:border-black">&lsaquo;</a>
                @endif

                @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                    @if($page == $products->currentPage())
                        <span class="w-8 h-8 rounded-md bg-[#10111f] text-white inline-flex items-center justify-center">{{ $page }}</span>
                    @elseif($page <= 5 || $page == $products->lastPage())
                        <a href="{{ $url }}" class="w-8 h-8 rounded-md border border-[#e5e5e5] text-[#555] inline-flex items-center justify-center hover:border-black">{{ $page }}</a>
                    @elseif($page == 6)
                        <span class="px-1 text-[#888]">...</span>
                    @endif
                @endforeach

                @if($products->hasMorePages())
                    <a href="{{ $products->nextPageUrl() }}" class="w-8 h-8 rounded-md border border-[#e5e5e5] text-[#555] inline-flex items-center justify-center hover:border-black">&rsaquo;</a>
                @else
                    <span class="w-8 h-8 rounded-md border border-[#e5e5e5] text-[#bbb] inline-flex items-center justify-center">&rsaquo;</span>
                @endif
            </nav>
        @endif
    @else
        <div class="py-20 text-center">
            <div class="text-4xl text-[#d5d5d5] mb-3"><i class="fa-solid fa-magnifying-glass"></i></div>
            <h3 class="text-lg font-semibold text-[#1f1f1f] mb-1">Không có sản phẩm nào</h3>
            <p class="text-sm text-[#7b7b7b]">Thử thay đổi bộ lọc để tìm thấy sản phẩm phù hợp.</p>
        </div>
    @endif
</div>