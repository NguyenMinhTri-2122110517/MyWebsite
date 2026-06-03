@extends('client.layout.app')

@section('title', 'Tất cả sản phẩm')

@section('content')
<div class="bg-[#f6f6f6] min-h-screen">
    <main class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-7">
        <nav class="flex items-center gap-2 text-[12px] text-[#8d8d8d] mb-5">
            <a href="{{ url('/') }}" class="hover:text-black transition-colors">Trang chủ</a>
            <span>/</span>
            <span class="text-[#5a5a5a] font-medium">Sản phẩm</span>
        </nav>

        <form id="product-filter-form" action="{{ route('product.index') }}" method="GET">
            <div class="grid grid-cols-12 gap-5 items-start">
                <aside class="col-span-12 xl:col-span-3">
                    <div class="bg-white border border-[#ececec] rounded-2xl p-4 xl:p-5">
                        <div>
                            <button type="button" class="w-full text-left font-semibold text-[14px] text-[#303030] mb-3">Danh mục</button>
                            <div class="space-y-2.5">
                                @foreach($categories as $cate)
                                    <label class="flex items-center justify-between gap-3 text-[13px] text-[#555] cursor-pointer">
                                        <span class="inline-flex items-center gap-2">
                                            <input type="radio" name="cateid" value="{{ $cate->cateid }}" {{ request('cateid') == $cate->cateid ? 'checked' : '' }} class="w-[14px] h-[14px] border-[#cfcfcf] text-black focus:ring-black">
                                            <span>{{ $cate->catename }}</span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-t border-[#efefef]">
                            <h3 class="font-semibold text-[14px] text-[#303030] mb-3">Giới tính</h3>
                            <div class="space-y-2 text-[13px] text-[#555]">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="gender[]" value="nam" {{ in_array('nam', (array) request()->input('gender', []), true) ? 'checked' : '' }} class="w-[14px] h-[14px] rounded border-[#cfcfcf] text-black focus:ring-black">
                                    <span>Nam</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="gender[]" value="nu" {{ in_array('nu', (array) request()->input('gender', []), true) ? 'checked' : '' }} class="w-[14px] h-[14px] rounded border-[#cfcfcf] text-black focus:ring-black">
                                    <span>Nữ</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="gender[]" value="unisex" {{ in_array('unisex', (array) request()->input('gender', []), true) ? 'checked' : '' }} class="w-[14px] h-[14px] rounded border-[#cfcfcf] text-black focus:ring-black">
                                    <span>Unisex</span>
                                </label>
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-t border-[#efefef]">
                            <h3 class="font-semibold text-[14px] text-[#303030] mb-3">Khoảng giá</h3>
                            <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-2">
                                <input type="number" name="price_min" value="{{ request('price_min') }}" placeholder="550000" class="w-full h-9 border border-[#e6e6e6] rounded-lg px-2.5 text-[12px] focus:border-black focus:ring-0">
                                <span class="text-[#c4c4c4]">-</span>
                                <input type="number" name="price_max" value="{{ request('price_max') }}" placeholder="1210000" class="w-full h-9 border border-[#e6e6e6] rounded-lg px-2.5 text-[12px] focus:border-black focus:ring-0">
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-t border-[#efefef]">
                            <h3 class="font-semibold text-[14px] text-[#303030] mb-3">Màu sắc</h3>
                            @php
                                $seededColors = [
                                    'trắng' => '#ffffff',
                                    'đen' => '#222222',
                                    'xám' => '#9ca3af',
                                    'be' => '#d8c3a5',
                                    'xanh navy' => '#1f3a5f',
                                    'xanh denim' => '#4f7cac',
                                    'nâu' => '#7c4f35',
                                    'hồng pastel' => '#f7c9d3',
                                    'kem' => '#f3ead6',
                                    'xanh rêu' => '#758f6b',
                                ];
                            @endphp
                            <div class="flex flex-wrap gap-2">
                                @foreach($seededColors as $colorName => $hexColor)
                                    <label class="relative cursor-pointer group" title="{{ ucfirst($colorName) }}">
                                        <input type="checkbox" name="color[]" value="{{ $colorName }}" {{ in_array($colorName, (array) request()->input('color', []), true) ? 'checked' : '' }} class="peer sr-only">
                                        <span class="block w-5 h-5 rounded-full border border-gray-300 peer-checked:ring-2 peer-checked:ring-black" style="background-color: {{ $hexColor }}"></span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-t border-[#efefef]">
                            <h3 class="font-semibold text-[14px] text-[#303030] mb-3">Kích cỡ</h3>
                            <div class="flex flex-wrap gap-2">
                                @foreach(['S', 'M', 'L', 'XL', 'XXL'] as $size)
                                    <button type="button" class="h-7 min-w-[34px] px-2.5 rounded-md border border-[#dfdfdf] text-[11px] text-[#444]">{{ $size }}</button>
                                @endforeach
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-t border-[#efefef]">
                            <h3 class="font-semibold text-[14px] text-[#303030] mb-3">Trạng thái</h3>
                            <div class="space-y-2 text-[13px] text-[#555]">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="condition[]" value="new" {{ in_array('new', (array) request()->input('condition', []), true) ? 'checked' : '' }} class="w-[14px] h-[14px] rounded border-[#cfcfcf] text-black focus:ring-black">
                                    <span>Mới về</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="checkbox" name="condition[]" value="sale" {{ in_array('sale', (array) request()->input('condition', []), true) ? 'checked' : '' }} class="w-[14px] h-[14px] rounded border-[#cfcfcf] text-black focus:ring-black">
                                    <span>Đang giảm giá</span>
                                </label>
                            </div>
                        </div>

                        <button type="button" id="btn-apply-filter" class="w-full mt-4 h-10 rounded-lg bg-[#0f1020] text-white text-[12px] font-semibold">
                            Xóa bộ lọc
                        </button>
                    </div>
                </aside>

                <section class="col-span-12 xl:col-span-9">
                    <div id="ajax-product-list">
                        @include('client.product.product_list')
                    </div>
                </section>
            </div>
        </form>
    </main>
</div>

{{-- Script xử lý AJAX giữ nguyên của bạn nhưng tối ưu hóa --}}
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('product-filter-form');
    const btnApply = document.getElementById('btn-apply-filter');
    const priceInputs = form.querySelectorAll('input[name="price_min"], input[name="price_max"]');
    let debounceTimer;

    function doFilter() {
        const formData = new URLSearchParams(new FormData(form)).toString();
        const url = `${form.action}?${formData}`;
        
        document.getElementById('ajax-product-list').style.opacity = '0.5';
        
        fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                document.getElementById('ajax-product-list').innerHTML = html;
                document.getElementById('ajax-product-list').style.opacity = '1';
                window.history.pushState({}, '', url);
            });
    }

    btnApply.addEventListener('click', function () {
        form.querySelectorAll('input[type="radio"], input[type="checkbox"]').forEach((input) => {
            input.checked = false;
        });

        ['price_min', 'price_max', 'sort'].forEach((name) => {
            const input = form.querySelector(`[name="${name}"]`);
            if (input) input.value = '';
        });

        doFilter();
    });
    form.addEventListener('change', function (event) {
        if (event.target.matches('input[type="radio"], input[type="checkbox"], select[name="sort"]')) {
            doFilter();
        }
    });

    priceInputs.forEach((input) => {
        input.addEventListener('input', function () {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(doFilter, 500);
        });
    });

    document.addEventListener('click', function (event) {
        const pageLink = event.target.closest('#ajax-product-list nav a');
        if (!pageLink) return;

        event.preventDefault();
        document.getElementById('ajax-product-list').style.opacity = '0.5';

        fetch(pageLink.href, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(res => res.text())
            .then(html => {
                document.getElementById('ajax-product-list').innerHTML = html;
                document.getElementById('ajax-product-list').style.opacity = '1';
                window.history.pushState({}, '', pageLink.href);
            });
    });
});
</script>
@endsection