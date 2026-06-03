@extends('client.layout.app')

@section('title', 'Chi tiết sản phẩm')

@section('content')

@php
    $allImages = collect([$product->image])
        ->merge($product->images?->pluck('image') ?? collect())
        ->filter()
        ->unique()
        ->values();

    $colorMap = [
        'trắng' => '#ffffff',
        'đen' => '#000000',
        'xám' => '#9ca3af',
        'be' => '#d6b98c',
        'xanh navy' => '#0f172a',
        'xanh denim' => '#3b5f8a',
        'nâu' => '#8b5e34',
        'hồng pastel' => '#f9a8d4',
        'kem' => '#f5f5dc',
        'xanh rêu' => '#4b6043',
    ];

    $sizes = ['S', 'M', 'L', 'XL'];

    $benefits = [
        [
            'icon' => 'fa-truck-fast',
            'title' => 'Miễn phí vận chuyển',
            'desc' => 'Đơn từ 499.000đ',
        ],
        [
            'icon' => 'fa-rotate-left',
            'title' => 'Đổi trả 7 ngày',
            'desc' => 'Nếu không hài lòng',
        ],
        [
            'icon' => 'fa-shield-heart',
            'title' => '100% chính hãng',
            'desc' => 'Cam kết chất lượng',
        ],
    ];

    $reviews = [
        [
            'avatar' => 'VY',
            'name' => 'Nguyễn Thảo Vy',
            'color' => 'bg-orange-100 text-orange-600',
            'stars' => 5,
            'content' => 'Sản phẩm đẹp, chất vải dày dặn, form mặc rất tôn dáng. Màu sắc bên ngoài rất sang.',
        ],
        [
            'avatar' => 'MA',
            'name' => 'Trần Mai Anh',
            'color' => 'bg-pink-100 text-pink-600',
            'stars' => 5,
            'content' => 'Giao hàng nhanh, đóng gói cẩn thận. Mặc đi làm rất lịch sự và dễ phối đồ.',
        ],
        [
            'avatar' => 'QC',
            'name' => 'Phạm Quỳnh Chi',
            'color' => 'bg-blue-100 text-blue-600',
            'stars' => 4.5,
            'content' => 'Đường may đẹp, không có chỉ thừa. Giá hợp lý so với chất lượng sản phẩm.',
        ],
    ];

    $ratingRows = [
        ['label' => '5★', 'percent' => '85%', 'count' => 94],
        ['label' => '4★', 'percent' => '45%', 'count' => 26],
        ['label' => '3★', 'percent' => '18%', 'count' => 6],
        ['label' => '2★', 'percent' => '8%', 'count' => 1],
        ['label' => '1★', 'percent' => '8%', 'count' => 1],
    ];
@endphp

<div class="bg-slate-50 py-8">
    <div class="mx-auto max-w-[1320px] px-4">

        <!-- PRODUCT DETAIL -->
        <div class="grid grid-cols-1 gap-8 rounded-3xl bg-white p-5 shadow-sm lg:grid-cols-2 lg:p-7">

            <!-- LEFT: PRODUCT IMAGES -->
            <div>
                <div class="relative overflow-hidden rounded-3xl border border-slate-200 bg-slate-100">
                    @if($product->discount_percent > 0)
                        <span class="absolute left-4 top-4 z-10 rounded-lg bg-orange-600 px-3 py-1.5 text-sm font-bold text-white">
                            -{{ $product->discount_percent }}%
                        </span>
                    @endif

                    <img
                        id="mainProductImage"
                        src="{{ asset('storage/products/' . $allImages->first()) }}"
                        alt="{{ $product->proname }}"
                        class="h-[520px] w-full object-cover"
                    >

                    <button
                        type="button"
                        class="absolute bottom-4 right-4 flex h-11 w-11 items-center justify-center rounded-full bg-white/90 text-slate-700 shadow-md transition hover:bg-orange-500 hover:text-white"
                    >
                        <i class="fa-solid fa-expand"></i>
                    </button>
                </div>

                <!-- THUMBNAILS -->
                <div class="mt-4 grid grid-cols-4 gap-4">
                    @foreach($allImages->take(4) as $index => $image)
                        <button
                            type="button"
                            onclick="changeProductImage('{{ asset('storage/products/' . $image) }}', this)"
                            class="product-thumb overflow-hidden rounded-2xl bg-white p-1 transition hover:border-orange-400 {{ $index === 0 ? 'border-2 border-orange-500' : 'border border-slate-200' }}"
                        >
                            <img
                                src="{{ asset('storage/products/' . $image) }}"
                                alt="{{ $product->proname }}"
                                class="h-24 w-full rounded-xl object-cover"
                            >
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- RIGHT: PRODUCT INFO -->
            <div class="flex flex-col">
                <div class="mb-3 flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-1 text-yellow-400">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>

                    <span class="text-sm font-semibold text-slate-600">
                        4.8 (128 đánh giá)
                    </span>

                    <span class="rounded-full bg-green-100 px-3 py-1 text-xs font-bold text-green-700">
                        Còn hàng
                    </span>
                </div>

                <h1 class="text-3xl font-bold leading-snug text-slate-900 lg:text-4xl">
                    {{ $product->proname }}
                </h1>

                <div class="mt-5">
                    @if($product->discount_percent > 0)
                        <div class="mb-2 flex items-center gap-3">
                            <span class="text-lg text-slate-400 line-through">
                                {{ number_format($product->price) }} đ
                            </span>

                            <span class="rounded-lg bg-orange-600 px-3 py-1 text-sm font-bold text-white">
                                -{{ $product->discount_percent }}%
                            </span>
                        </div>
                    @endif

                    <p class="text-4xl font-extrabold text-orange-600">
                        {{ number_format($product->final_price) }} đ
                    </p>
                </div>

                <p class="mt-5 max-w-2xl text-base leading-7 text-slate-600">
                    Sản phẩm thời trang cao cấp, thiết kế hiện đại, dễ phối đồ và phù hợp cho nhiều phong cách khác nhau.
                </p>

                <!-- COLOR -->
                <div class="mt-6">
                    <p class="mb-3 font-bold text-slate-800">
                        Màu sắc:
                    </p>

                    <div class="flex flex-wrap items-center gap-3">
                        @foreach($colorMap as $colorName => $colorCode)
                            @php
                                $variantItem = isset($colorVariants)
                                    ? $colorVariants->firstWhere('color', $colorName)
                                    : null;

                                $variantProduct = $variantItem['product'] ?? null;
                                $isActiveColor = $colorName === ($selectedColorName ?? null);
                            @endphp

                            @if($variantProduct)
                                <a
                                    href="{{ route('product.show', $variantProduct->slug) }}"
                                    title="{{ ucfirst($colorName) }}"
                                    class="relative flex h-9 w-9 items-center justify-center rounded-full no-underline transition hover:scale-110 {{ $isActiveColor ? 'border-2 border-orange-500 ring-2 ring-orange-200' : 'border border-slate-300' }}"
                                    style="background-color: {{ $colorCode }};"
                                >
                                    @if(in_array($colorName, ['trắng', 'kem']))
                                        <span class="absolute inset-0 rounded-full border border-slate-300"></span>
                                    @endif

                                    @if($isActiveColor)
                                        <span class="absolute -bottom-1 -right-1 flex h-4 w-4 items-center justify-center rounded-full bg-orange-500 text-[9px] text-white">
                                            ✓
                                        </span>
                                    @endif
                                </a>
                            @else
                                <button
                                    type="button"
                                    disabled
                                    title="{{ ucfirst($colorName) }} chưa có"
                                    class="relative h-9 w-9 cursor-not-allowed rounded-full border border-slate-200 opacity-30"
                                    style="background-color: {{ $colorCode }};"
                                >
                                    @if(in_array($colorName, ['trắng', 'kem']))
                                        <span class="absolute inset-0 rounded-full border border-slate-300"></span>
                                    @endif
                                </button>
                            @endif
                        @endforeach
                    </div>

                    <p class="mt-2 text-sm text-slate-500">
                        Đang chọn:
                        <span class="font-bold text-orange-600">
                            {{ ucfirst($selectedColorName ?? 'trắng') }}
                        </span>
                    </p>
                </div>

                <!-- SIZE -->
                <div class="mt-6">
                    <p class="mb-3 font-bold text-slate-800">
                        Kích thước:
                    </p>

                    <div class="flex flex-wrap gap-3">
                        @foreach($sizes as $index => $size)
                            <button
                                type="button"
                                onclick="selectSize(this, '{{ $size }}')"
                                class="size-option h-10 min-w-12 rounded-xl px-4 font-bold transition {{ $index === 0 ? 'border border-orange-500 bg-orange-50 text-orange-600' : 'border border-slate-200 text-slate-700 hover:border-orange-400 hover:text-orange-500' }}"
                            >
                                {{ $size }}
                            </button>
                        @endforeach
                    </div>

                    <input type="hidden" id="selectedSizeInput" value="S">
                </div>

                <!-- QUANTITY -->
                <div class="mt-6">
                    <p class="mb-3 font-bold text-slate-800">
                        Số lượng:
                    </p>

                    <div class="inline-flex h-11 items-center overflow-hidden rounded-xl border border-slate-200">
                        <button
                            type="button"
                            onclick="changeQuantity(-1)"
                            class="h-full w-12 bg-slate-50 text-lg font-bold text-slate-600 transition hover:bg-orange-50 hover:text-orange-500"
                        >
                            -
                        </button>

                        <input
                            id="quantityInput"
                            type="number"
                            value="1"
                            min="1"
                            class="h-full w-16 border-x border-slate-200 text-center font-bold outline-none"
                        >

                        <button
                            type="button"
                            onclick="changeQuantity(1)"
                            class="h-full w-12 bg-slate-50 text-lg font-bold text-slate-600 transition hover:bg-orange-50 hover:text-orange-500"
                        >
                            +
                        </button>
                    </div>
                </div>

                <!-- CART ACTIONS -->
                <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <form
                        action="{{ route('cart.add', ['id' => $product->id]) }}"
                        method="POST"
                        class="js-add-to-cart-form"
                        data-product-name="{{ $product->proname }}"
                    >
                        @csrf

                        <input type="hidden" name="color" id="cartColorInput" value="{{ $selectedColorName }}">
                        <input type="hidden" name="size" id="cartSizeInput" value="S">
                        <input type="hidden" name="quantity" id="cartQuantityInput" value="1">

                        <button
                            type="submit"
                            class="flex h-[52px] w-full items-center justify-center gap-3 rounded-2xl border border-orange-500 bg-white px-6 font-bold text-orange-600 transition hover:bg-orange-50"
                        >
                            <i class="fa-solid fa-cart-shopping"></i>
                            Thêm vào giỏ hàng
                        </button>
                    </form>

                    <button
                        type="button"
                        onclick="buyNow()"
                        class="h-[52px] rounded-2xl bg-gradient-to-r from-orange-400 to-orange-600 px-6 font-bold text-white shadow-lg shadow-orange-500/20 transition hover:from-orange-500 hover:to-orange-700"
                    >
                        Mua ngay
                    </button>
                </div>

                <!-- BENEFITS -->
                <div class="mt-6 grid grid-cols-1 gap-3 rounded-2xl border border-slate-200 bg-slate-50 p-4 sm:grid-cols-3">
                    @foreach($benefits as $benefit)
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-white text-orange-500 shadow-sm">
                                <i class="fa-solid {{ $benefit['icon'] }}"></i>
                            </div>

                            <div>
                                <p class="text-sm font-bold text-slate-800">
                                    {{ $benefit['title'] }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $benefit['desc'] }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- DESCRIPTION + RELATED PRODUCTS -->
        <div class="mt-8 grid grid-cols-1 gap-8 lg:grid-cols-12">

            <!-- DESCRIPTION -->
            <div class="rounded-3xl bg-white p-6 shadow-sm lg:col-span-7">
                <div class="mb-5 flex flex-wrap gap-8 border-b border-slate-200">
                    <button class="border-b-2 border-orange-500 pb-3 font-bold text-orange-600">
                        Mô tả sản phẩm
                    </button>

                    <button class="pb-3 font-bold text-slate-600 transition hover:text-orange-500">
                        Thông số
                    </button>

                    <button class="pb-3 font-bold text-slate-600 transition hover:text-orange-500">
                        Hướng dẫn bảo quản
                    </button>
                </div>

                <div class="prose max-w-none text-slate-700 prose-p:leading-8 prose-li:leading-8">
                    {!! $product->description !!}
                </div>
            </div>

            <!-- RELATED PRODUCTS -->
            <div class="rounded-3xl bg-white p-6 shadow-sm lg:col-span-5">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-xl font-bold text-slate-900">
                        Sản phẩm liên quan
                    </h2>

                    <a href="/san-pham" class="text-sm font-bold text-orange-500 no-underline transition hover:text-orange-600">
                        Xem thêm
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    @forelse($relatedProducts as $related)
                        <div class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:-translate-y-1 hover:shadow-lg">
                            <a href="{{ route('product.show', $related->slug) }}" class="block overflow-hidden bg-slate-100 no-underline">
                                <img
                                    src="{{ asset('storage/products/' . $related->image) }}"
                                    alt="{{ $related->proname }}"
                                    class="h-40 w-full object-cover transition duration-300 group-hover:scale-105"
                                >
                            </a>

                            <div class="p-3">
                                <h3 class="line-clamp-2 min-h-[40px] text-sm font-bold text-slate-800">
                                    {{ $related->proname }}
                                </h3>

                                @if($related->discount_percent > 0)
                                    <div class="mt-2 flex items-center gap-2">
                                        <span class="font-extrabold text-orange-600">
                                            {{ number_format($related->final_price) }} đ
                                        </span>

                                        <span class="text-xs text-slate-400 line-through">
                                            {{ number_format($related->price) }} đ
                                        </span>
                                    </div>
                                @else
                                    <p class="mt-2 font-extrabold text-orange-600">
                                        {{ number_format($related->final_price) }} đ
                                    </p>
                                @endif

                                <a
                                    href="{{ route('product.show', $related->slug) }}"
                                    class="mt-3 flex h-9 items-center justify-center rounded-xl border border-orange-500 text-sm font-bold text-orange-600 no-underline transition hover:bg-orange-500 hover:text-white"
                                >
                                    Xem sản phẩm
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="col-span-2 rounded-2xl border border-slate-200 bg-slate-50 p-5 text-center text-slate-500">
                            Chưa có sản phẩm liên quan.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- REVIEWS -->
        <div class="mt-8 rounded-3xl bg-white p-6 shadow-sm">
            <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
                <h2 class="text-2xl font-bold text-slate-900">
                    Đánh giá sản phẩm
                </h2>

                <a href="#" class="text-sm font-bold text-orange-500 no-underline transition hover:text-orange-600">
                    Xem tất cả đánh giá
                    <i class="fa-solid fa-arrow-right ml-1"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="rounded-3xl border border-slate-200 bg-slate-50 p-5 lg:col-span-4">
                    <div class="flex items-end gap-2">
                        <span class="text-5xl font-extrabold text-slate-900">4.8</span>
                        <span class="mb-2 text-xl font-bold text-slate-500">/ 5</span>
                    </div>

                    <div class="mt-3 flex text-xl text-yellow-400">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>

                    <p class="mt-2 text-sm text-slate-500">
                        Dựa trên 128 đánh giá
                    </p>

                    <div class="mt-5 space-y-3">
                        @foreach($ratingRows as $row)
                            <div class="flex items-center gap-3">
                                <span class="w-8 text-sm font-bold">
                                    {{ $row['label'] }}
                                </span>

                                <div class="h-2 flex-1 rounded-full bg-slate-200">
                                    <div class="h-2 rounded-full bg-yellow-400" style="width: {{ $row['percent'] }}"></div>
                                </div>

                                <span class="w-8 text-sm text-slate-500">
                                    {{ $row['count'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:col-span-8 xl:grid-cols-3">
                    @foreach($reviews as $review)
                        <div class="rounded-3xl border border-slate-200 p-5">
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-full font-bold {{ $review['color'] }}">
                                    {{ $review['avatar'] }}
                                </div>

                                <div>
                                    <h4 class="font-bold text-slate-900">
                                        {{ $review['name'] }}
                                    </h4>

                                    <div class="text-sm text-yellow-400">
                                        @for($i = 1; $i <= floor($review['stars']); $i++)
                                            <i class="fa-solid fa-star"></i>
                                        @endfor

                                        @if($review['stars'] == 4.5)
                                            <i class="fa-solid fa-star-half-stroke"></i>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <p class="mt-4 text-sm leading-6 text-slate-600">
                                {{ $review['content'] }}
                            </p>

                            <p class="mt-4 text-xs font-semibold text-green-600">
                                <i class="fa-solid fa-circle-check mr-1"></i>
                                Đã mua hàng
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    const routes = {
        cartShow: @json(route('cart.show')),
        checkout: @json(route('cart.checkout')),
    };

    function changeProductImage(imageUrl, button) {
        const mainImage = document.getElementById('mainProductImage');

        if (mainImage) {
            mainImage.src = imageUrl;
        }

        document.querySelectorAll('.product-thumb').forEach((thumb) => {
            thumb.classList.remove('border-2', 'border-orange-500');
            thumb.classList.add('border', 'border-slate-200');
        });

        button.classList.remove('border', 'border-slate-200');
        button.classList.add('border-2', 'border-orange-500');
    }

    function selectSize(button, size) {
        document.querySelectorAll('.size-option').forEach((item) => {
            item.classList.remove('border-orange-500', 'bg-orange-50', 'text-orange-600');
            item.classList.add('border-slate-200', 'text-slate-700');
        });

        button.classList.remove('border-slate-200', 'text-slate-700');
        button.classList.add('border-orange-500', 'bg-orange-50', 'text-orange-600');

        setInputValue('selectedSizeInput', size);
        setInputValue('cartSizeInput', size);
    }

    function changeQuantity(change) {
        const quantityInput = document.getElementById('quantityInput');
        if (!quantityInput) return;

        const currentValue = parseInt(quantityInput.value) || 1;
        const newValue = Math.max(1, currentValue + change);

        quantityInput.value = newValue;
        setInputValue('cartQuantityInput', newValue);
    }

    function setInputValue(id, value) {
        const input = document.getElementById(id);

        if (input) {
            input.value = value;
        }
    }

    async function submitCartForm(redirectUrl) {
        const form = document.querySelector('.js-add-to-cart-form');

        if (!form) return;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                },
            });

            const data = await response.json();

            if (response.status === 401 && data.redirect) {
                alert(data.message || 'Vui lòng đăng nhập trước.');
                window.location.href = data.redirect;
                return;
            }

            if (data.status === 'success') {
                window.location.href = redirectUrl;
                return;
            }

            alert(data.message || 'Không thể thêm sản phẩm vào giỏ hàng.');
        } catch (error) {
            console.error(error);
            alert('Có lỗi xảy ra, vui lòng thử lại.');
        }
    }

    function buyNow() {
        submitCartForm(routes.checkout);
    }

    document.querySelectorAll('.js-add-to-cart-form').forEach((form) => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            submitCartForm(routes.cartShow);
        });
    });

    const quantityInput = document.getElementById('quantityInput');

    if (quantityInput) {
        quantityInput.addEventListener('input', function() {
            const value = Math.max(1, parseInt(this.value) || 1);

            this.value = value;
            setInputValue('cartQuantityInput', value);
        });
    }
</script>

@endsection