@extends('client.layout.app')

@section('title', 'Giỏ hàng')

@section('content')
@php
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

$cart = Session::get('cart', []);
$total = 0;
@endphp

<section class="min-h-screen bg-[#faf8f4] py-10">
    <div class="max-w-[1600px] mx-auto px-6">

        {{-- Breadcrumb --}}
        <div class="text-sm text-gray-500 mb-5">
            <a href="{{ url('/') }}" class="text-blue-600 hover:text-black">
                Trang chủ
            </a>
            <span class="mx-2">/</span>
            <span>Giỏ hàng</span>
        </div>

        {{-- Title --}}
        <div class="mb-7">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-900 font-serif">
                Giỏ hàng của bạn
            </h1>

            <p class="text-gray-500 mt-3">
                {{ count($cart) }} sản phẩm trong giỏ hàng
            </p>
        </div>

        {{-- Message --}}
        <div id="cart-message" class="mb-6"></div>

        @if(empty($cart))
        <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-2xl p-6">
            Giỏ hàng đang trống.
        </div>

        <div class="mt-6">
            <a href="{{ url('/') }}"
                class="inline-flex items-center justify-center gap-2 border border-black text-black px-8 py-4 rounded-full font-semibold transition">
                ← Tiếp tục mua sắm
            </a>
        </div>
        @else
        <div class="grid grid-cols-1 xl:grid-cols-[1fr_360px] gap-7 items-start">

            {{-- LEFT: Cart items --}}
            <div class="min-w-0">
                <div class="bg-white border border-[#eee5dc] rounded-2xl shadow-sm overflow-hidden">

                    {{-- Header --}}
                    <div class="hidden xl:grid grid-cols-[90px_minmax(220px,1fr)_105px_130px_115px] gap-4 px-5 py-5 border-b border-[#eee5dc] text-sm font-bold text-gray-900 items-center">
                        <div class="text-center">Hình ảnh</div>
                        <div>Sản phẩm</div>
                        <div>Đơn giá</div>
                        <div>Số lượng</div>
                        <div>Thành tiền</div>
                    </div>

                    {{-- Items --}}
                    @foreach ($cart as $cartKey => $item)
                    @php
                    $lineTotal = $item['price'] * $item['quantity'];
                    $total += $lineTotal;

                    $productImage = $item['thumbnail']
                    ?? $item['image']
                    ?? $item['photo']
                    ?? $item['img']
                    ?? null;

                    if (!$productImage) {
                    $productImage = DB::table('product_image')
                    ->where('product_id', $item['productid'])
                    ->value('thumbnail');
                    }

                    $imageUrl = null;

                    if ($productImage) {
                    if (Str::startsWith($productImage, ['http://', 'https://', 'storage/', 'uploads/', 'images/'])) {
                    $imageUrl = asset($productImage);
                    } else {
                    $imageUrl = asset('storage/products/' . $productImage);
                    }
                    }
                    @endphp

                    {{-- Swipe row --}}
                    <div class="relative overflow-hidden border-b border-[#f0e8df] last:border-b-0 swipe-row">

                        {{-- Delete button behind item --}}
                        <div class="absolute inset-y-0 right-0 w-[100px] bg-red-500 flex items-center justify-center">
                            <a
                                href="{{ route('cart.remove', ['id' => $cartKey]) }}"
                                class="text-white font-bold text-sm px-4 py-3"
                                onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này khỏi giỏ hàng?')">
                                Xóa
                            </a>
                        </div>

                        {{-- Main content --}}
                        <div
                            class="swipe-content relative z-10 bg-white grid grid-cols-1 xl:grid-cols-[90px_minmax(220px,1fr)_105px_130px_115px] gap-4 xl:items-center px-5 py-4 transition-transform duration-300 cursor-grab active:cursor-grabbing"
                            data-open="false">

                            {{-- Image --}}
                            <div class="flex justify-start xl:justify-center">
                                <div class="w-[72px] h-[92px] rounded-xl overflow-hidden bg-[#eee8dd] flex-shrink-0 flex items-center justify-center">
                                    @if($imageUrl)
                                    <img src="{{ $imageUrl }}"
                                        alt="{{ $item['proname'] }}"
                                        class="w-full h-full object-cover">
                                    @else
                                    <span class="text-center text-xs font-bold text-[#8b7d6d] px-2">
                                        FASHION<br>ITEM
                                    </span>
                                    @endif
                                </div>
                            </div>

                            {{-- Product info --}}
                            <div class="min-w-0">
                                <h3 class="!text-[15px] !leading-6 !font-bold text-gray-900 max-w-[240px] mb-0">
                                    {{ $item['proname'] }}
                                </h3>

                                @if(isset($item['size']))
                                <p class="text-xs text-gray-500 mt-2">
                                    Size: {{ $item['size'] }}
                                </p>
                                @endif

                                @if(isset($item['color']))
                                <p class="text-xs text-gray-500 mt-1">
                                    Màu sắc: {{ $item['color'] }}
                                </p>
                                @endif

                                <p class="xl:hidden text-xs text-gray-400 mt-3">
                                    Vuốt sang trái để xóa
                                </p>
                            </div>

                            {{-- Price --}}
                            <div class="text-gray-900 font-semibold whitespace-nowrap text-[13px]">
                                <span class="xl:hidden text-gray-500 font-normal mr-2">
                                    Đơn giá:
                                </span>
                                {{ number_format($item['price']) }}đ
                            </div>

                            {{-- Quantity --}}
                            <div>
                                <span class="xl:hidden text-gray-500 text-sm block mb-2">
                                    Số lượng:
                                </span>

                                <div class="inline-flex items-center border border-[#ddd1c7] rounded-full overflow-hidden bg-white">
                                    <button type="button"
                                        class="qty-minus w-8 h-8 text-base hover:bg-[#f6efe7] transition">
                                        −
                                    </button>

                                    <input
                                        type="number"
                                        min="1"
                                        value="{{ $item['quantity'] }}"
                                        class="cart-quantity w-9 h-8 text-center border-0 focus:ring-0 font-semibold text-[13px] [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none"
                                        data-product-id="{{ $cartKey }}"
                                        data-update-url="{{ route('cart.update', ['id' => $cartKey]) }}">

                                    <button type="button"
                                        class="qty-plus w-8 h-8 text-base hover:bg-[#f6efe7] transition">
                                        +
                                    </button>
                                </div>
                            </div>
                            {{-- Line total --}}
                            <div class="text-[#8b1e1e] font-bold whitespace-nowrap text-[13px]">
                                <span class="xl:hidden text-gray-500 font-normal mr-2">
                                    Thành tiền:
                                </span>

                                <span id="line-total-{{ $cartKey }}">
                                    {{ number_format($lineTotal) }}đ
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Continue shopping --}}
                <div class="mt-7">
                    <a href="{{ url('/') }}"
                        class="inline-flex items-center justify-center gap-2 border border-black text-black px-10 py-4 rounded-full font-semibold transition">
                        ← Tiếp tục mua sắm
                    </a>
                </div>
            </div>

            {{-- RIGHT: Order summary --}}
            <div class="space-y-5">
                <div class="bg-white border border-[#eee5dc] rounded-2xl shadow-sm p-7 xl:sticky xl:top-6">
                    <h2 class="text-3xl font-bold text-gray-900 font-serif mb-6">
                        Đơn hàng của bạn
                    </h2>

                    <div class="space-y-4 text-sm">
                        <div class="flex justify-between items-center gap-4">
                            <span class="text-gray-600">Tạm tính</span>
                            <strong id="cart-subtotal" class="text-gray-900 whitespace-nowrap">
                                {{ number_format($total) }}đ
                            </strong>
                        </div>

                        <div class="flex justify-between items-center gap-4">
                            <span class="text-gray-600">Phí vận chuyển</span>
                            <strong class="text-gray-900 whitespace-nowrap">
                                Miễn phí
                            </strong>
                        </div>
                    </div>

                    <div class="border-t border-[#eee5dc] my-6"></div>

                    <div class="flex justify-between items-center gap-4 mb-2">
                        <span class="text-lg font-bold text-gray-900">
                            Tổng tiền
                        </span>

                        <span id="cart-total" class="text-2xl font-extrabold text-[#8b1e1e] whitespace-nowrap">
                            {{ number_format($total) }}đ
                        </span>
                    </div>

                    <p class="text-xs text-gray-500 mb-6">
                        Đã bao gồm VAT nếu có
                    </p>

                    <a href="{{ route('cart.checkout') }}"
                        class="w-full flex items-center justify-center gap-2 bg-[#f5b301] text-black font-extrabold py-4 rounded-full hover:bg-[#e5a700] transition">
                        🔒 Đặt hàng
                    </a>

                    <p class="text-center text-sm text-gray-500 mt-4">
                        ♡ Thanh toán an toàn & bảo mật
                    </p>
                </div>

                {{-- Coupon --}}
                <div class="bg-white border border-[#eee5dc] rounded-2xl shadow-sm p-7">
                    <h3 class="text-2xl font-bold text-gray-900 font-serif mb-4">
                        Mã giảm giá
                    </h3>

                    <div class="flex gap-2">
                        <input type="text"
                            placeholder="Nhập mã giảm giá"
                            class="flex-1 min-w-0 border border-[#ddd1c7] rounded-lg px-3 py-3 text-sm focus:outline-none focus:ring-1 focus:ring-black">

                        <button type="button"
                            class="border border-black text-black px-4 py-3 rounded-lg text-sm font-semibold hover:bg-black hover:text-white transition whitespace-nowrap">
                            Áp dụng
                        </button>
                    </div>

                    <p class="text-xs text-gray-500 mt-3">
                        Mã giảm giá sẽ được áp dụng ở trang thanh toán.
                    </p>
                </div>

                {{-- Note --}}
                <div class="bg-white border border-[#eee5dc] rounded-2xl shadow-sm p-7">
                    <h3 class="text-2xl font-bold text-gray-900 font-serif mb-4">
                        Ghi chú đơn hàng
                    </h3>

                    <textarea
                        rows="4"
                        placeholder="Ghi chú về đơn hàng nếu có..."
                        class="w-full border border-[#ddd1c7] rounded-lg px-3 py-3 text-sm focus:outline-none focus:ring-1 focus:ring-black resize-none"></textarea>
                </div>
            </div>
        </div>

        {{-- Benefits --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mt-12 pt-8 border-t border-[#e8ded3]">
            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-full border border-[#ddd1c7] bg-white flex items-center justify-center text-xl">
                    🚚
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Miễn phí vận chuyển</h4>
                    <p class="text-gray-500 text-sm">Đơn hàng từ 799.000đ</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-full border border-[#ddd1c7] bg-white flex items-center justify-center text-xl">
                    ↻
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Đổi trả dễ dàng</h4>
                    <p class="text-gray-500 text-sm">Trong 7 ngày</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-full border border-[#ddd1c7] bg-white flex items-center justify-center text-xl">
                    🛡
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Thanh toán an toàn</h4>
                    <p class="text-gray-500 text-sm">100% bảo mật</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="w-11 h-11 rounded-full border border-[#ddd1c7] bg-white flex items-center justify-center text-xl">
                    🎧
                </div>
                <div>
                    <h4 class="font-bold text-gray-900 text-sm">Hỗ trợ 24/7</h4>
                    <p class="text-gray-500 text-sm">1900 1234</p>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection

@section('scripts')
<script>
    function showCartMessage(type, message) {
        const cartMessage = document.getElementById("cart-message");

        let className = "";

        if (type === "success") {
            className = "bg-green-50 border border-green-200 text-green-700";
        } else {
            className = "bg-red-50 border border-red-200 text-red-700";
        }

        cartMessage.innerHTML = `
            <div class="${className} rounded-xl px-5 py-4">
                ${message}
            </div>
        `;

        setTimeout(function() {
            cartMessage.innerHTML = "";
        }, 1500);
    }

    function formatMoney(value) {
        value = String(value).replace(/[^\d]/g, "");

        if (value === "") {
            return "0đ";
        }

        return Number(value).toLocaleString("en-US") + "đ";
    }

    function updateCartQuantity(input) {
        let quantity = parseInt(input.value);
        const productId = input.dataset.productId;
        const updateUrl = input.dataset.updateUrl;

        if (isNaN(quantity) || quantity < 1) {
            quantity = 1;
            input.value = 1;
        }

        fetch(updateUrl, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    quantity: quantity
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    const lineTotal = document.getElementById("line-total-" + productId);
                    const cartTotal = document.getElementById("cart-total");
                    const cartSubtotal = document.getElementById("cart-subtotal");

                    if (lineTotal) {
                        lineTotal.innerText = data.line_total + "đ";
                    }

                    if (cartTotal) {
                        cartTotal.innerText = data.cart_total + "đ";
                    }

                    if (cartSubtotal) {
                        cartSubtotal.innerText = data.cart_total + "đ";
                    }

                    showCartMessage("success", "Đã cập nhật số lượng sản phẩm.");
                } else {
                    showCartMessage("error", data.message || "Không cập nhật được số lượng.");
                }
            })
            .catch(error => {
                console.error(error);
                showCartMessage("error", "Có lỗi xảy ra khi cập nhật số lượng.");
            });
    }

    document.querySelectorAll(".cart-quantity").forEach(function(input) {
        input.addEventListener("change", function() {
            updateCartQuantity(this);
        });
    });

    document.querySelectorAll(".qty-minus").forEach(function(button) {
        button.addEventListener("click", function() {
            const input = this.parentElement.querySelector(".cart-quantity");
            let value = parseInt(input.value);

            if (isNaN(value) || value <= 1) {
                value = 1;
            } else {
                value = value - 1;
            }

            input.value = value;
            updateCartQuantity(input);
        });
    });

    document.querySelectorAll(".qty-plus").forEach(function(button) {
        button.addEventListener("click", function() {
            const input = this.parentElement.querySelector(".cart-quantity");
            let value = parseInt(input.value);

            if (isNaN(value) || value < 1) {
                value = 1;
            } else {
                value = value + 1;
            }

            input.value = value;
            updateCartQuantity(input);
        });
    });

    document.querySelectorAll(".swipe-row").forEach(function(row) {
        const content = row.querySelector(".swipe-content");

        let startX = 0;
        let currentX = 0;
        let isDragging = false;
        const maxSwipe = 100;

        function closeOtherRows() {
            document.querySelectorAll(".swipe-content").forEach(function(item) {
                if (item !== content) {
                    item.style.transform = "translateX(0px)";
                    item.dataset.open = "false";
                }
            });
        }

        function getClientX(event) {
            if (event.touches && event.touches.length > 0) {
                return event.touches[0].clientX;
            }

            return event.clientX;
        }

        function startDrag(event) {
            if (
                event.target.closest("button") ||
                event.target.closest("input") ||
                event.target.closest("a")
            ) {
                return;
            }

            closeOtherRows();

            isDragging = true;
            startX = getClientX(event);
            currentX = content.dataset.open === "true" ? -maxSwipe : 0;

            content.classList.remove("duration-300");
        }

        function moveDrag(event) {
            if (!isDragging) return;

            const moveX = getClientX(event) - startX;
            let translateX = currentX + moveX;

            if (translateX > 0) {
                translateX = 0;
            }

            if (translateX < -maxSwipe) {
                translateX = -maxSwipe;
            }

            content.style.transform = `translateX(${translateX}px)`;
        }

        function endDrag() {
            if (!isDragging) return;

            isDragging = false;
            content.classList.add("duration-300");

            const matrix = new DOMMatrixReadOnly(window.getComputedStyle(content).transform);
            const translateX = matrix.m41;

            if (translateX < -45) {
                content.style.transform = `translateX(-${maxSwipe}px)`;
                content.dataset.open = "true";
            } else {
                content.style.transform = "translateX(0px)";
                content.dataset.open = "false";
            }
        }

        content.addEventListener("mousedown", startDrag);
        document.addEventListener("mousemove", moveDrag);
        document.addEventListener("mouseup", endDrag);

        content.addEventListener("touchstart", startDrag, {
            passive: true
        });
        content.addEventListener("touchmove", moveDrag, {
            passive: true
        });
        content.addEventListener("touchend", endDrag);
    });
</script>
@endsection