@extends('client.layout.app')

@section('title', 'Thanh toán')

@section('content')
@php
$cart = Session::get('cart', []);
$total = 0;
@endphp
<section class="min-h-screen bg-[#faf7f2] py-10">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <div class="mb-4 flex items-center gap-2 text-sm text-gray-500">
            <a href="{{ url('/') }}" class="transition hover:text-[#9a6a3a]">Trang chủ</a>
            <span>/</span>
            <a href="{{ route('cart.show') }}" class="transition hover:text-[#9a6a3a]">Giỏ hàng</a>
            <span>/</span>
            <span class="font-medium text-[#9a6a3a]">Thanh toán</span>
        </div>

        {{-- Title --}}
        <div class="mb-8">
            <h1 class="font-serif text-4xl font-semibold tracking-tight text-gray-950 md:text-5xl">
                Thông tin đặt hàng
            </h1>
            <p class="mt-3 text-sm text-gray-500">
                Vui lòng kiểm tra thông tin giao hàng và đơn hàng trước khi đặt hàng.
            </p>
        </div>

        <div class="grid grid-cols-1 gap-7 lg:grid-cols-12">

            {{-- Left: Form --}}
            <div class="lg:col-span-7">
                <form action="{{ route('cart.save') }}" method="POST"
                    class="rounded-3xl border border-gray-200 bg-white p-5 shadow-[0_18px_45px_rgba(15,23,42,0.08)] sm:p-7">
                    @csrf

                    {{-- Shipping info --}}
                    <div class="mb-6 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#f5eee4] text-[#8b5e34]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 7.5a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 1115 0" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold text-gray-950">Thông tin giao hàng</h2>
                            <p class="text-sm text-gray-500">Thông tin này sẽ được dùng để giao đơn hàng.</p>
                        </div>
                    </div>

                    <div class="space-y-5">
                        {{-- Fullname --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-800">
                                Họ tên <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 7.5a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a8.25 8.25 0 1115 0" />
                                    </svg>
                                </span>

                                <input type="text" name="fullname" value="{{ old('fullname') }}"
                                    placeholder="Nhập họ và tên"
                                    class="w-full rounded-xl border bg-white py-3 pl-12 pr-4 text-sm text-gray-800 outline-none transition placeholder:text-gray-400
                                           {{ $errors->has('fullname') ? 'border-red-400 ring-2 ring-red-100' : 'border-gray-200 focus:border-[#b88958] focus:ring-4 focus:ring-[#b88958]/10' }}">
                            </div>

                            @error('fullname')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-800">
                                Số điện thoại <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106a1.125 1.125 0 00-1.173.417l-.97 1.293a1.125 1.125 0 01-1.21.38 12.035 12.035 0 01-7.143-7.143 1.125 1.125 0 01.38-1.21l1.293-.97a1.125 1.125 0 00.417-1.173L6.963 3.102A1.125 1.125 0 005.872 2.25H4.5A2.25 2.25 0 002.25 4.5v2.25z" />
                                    </svg>
                                </span>

                                <input type="text" name="phone" value="{{ old('phone') }}"
                                    placeholder="Nhập số điện thoại"
                                    class="w-full rounded-xl border bg-white py-3 pl-12 pr-4 text-sm text-gray-800 outline-none transition placeholder:text-gray-400
                                           {{ $errors->has('phone') ? 'border-red-400 ring-2 ring-red-100' : 'border-gray-200 focus:border-[#b88958] focus:ring-4 focus:ring-[#b88958]/10' }}">
                            </div>

                            @error('phone')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-800">
                                Email
                            </label>

                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M21.75 6.75v10.5A2.25 2.25 0 0119.5 19.5h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0l-7.5-4.615A2.25 2.25 0 012.25 6.993V6.75" />
                                    </svg>
                                </span>

                                <input type="email" name="email" value="{{ old('email') }}"
                                    placeholder="Nhập email"
                                    class="w-full rounded-xl border bg-white py-3 pl-12 pr-4 text-sm text-gray-800 outline-none transition placeholder:text-gray-400
                                           {{ $errors->has('email') ? 'border-red-400 ring-2 ring-red-100' : 'border-gray-200 focus:border-[#b88958] focus:ring-4 focus:ring-[#b88958]/10' }}">
                            </div>

                            @error('email')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Address --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-800">
                                Địa chỉ <span class="text-red-500">*</span>
                            </label>

                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-gray-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" />
                                    </svg>
                                </span>

                                <input type="text" name="address" value="{{ old('address') }}"
                                    placeholder="Nhập địa chỉ giao hàng"
                                    class="w-full rounded-xl border bg-white py-3 pl-12 pr-4 text-sm text-gray-800 outline-none transition placeholder:text-gray-400
                                           {{ $errors->has('address') ? 'border-red-400 ring-2 ring-red-100' : 'border-gray-200 focus:border-[#b88958] focus:ring-4 focus:ring-[#b88958]/10' }}">
                            </div>

                            @error('address')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Note --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-800">
                                Ghi chú
                            </label>

                            <textarea name="note" rows="4"
                                placeholder="Nhập ghi chú cho đơn hàng nếu có"
                                class="w-full resize-none rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-800 outline-none transition placeholder:text-gray-400 focus:border-[#b88958] focus:ring-4 focus:ring-[#b88958]/10">{{ old('note') }}</textarea>

                            @error('note')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Payment --}}
                    <div class="mt-7 border-t border-gray-100 pt-6">
                        <div class="mb-4 flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#f5eee4] text-[#8b5e34]">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15A2.25 2.25 0 0021.75 17.25V6.75A2.25 2.25 0 0019.5 4.5h-15A2.25 2.25 0 002.25 6.75v10.5A2.25 2.25 0 004.5 19.5z" />
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-xl font-semibold text-gray-950">Phương thức thanh toán</h2>
                                <p class="text-sm text-gray-500">Chọn hình thức thanh toán phù hợp.</p>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                            {{-- COD --}}
                            <label class="group relative cursor-pointer">
                                <input type="radio" name="payment_method" value="cod"
                                    class="peer sr-only"
                                    {{ old('payment_method', 'cod') == 'cod' ? 'checked' : '' }}>

                                <div class="flex min-h-[112px] items-center gap-4 rounded-2xl border border-gray-200 bg-white p-4 transition
                                                peer-checked:border-[#b88958] peer-checked:bg-[#fbf4ea] peer-checked:shadow-[0_12px_30px_rgba(184,137,88,0.16)]
                                                hover:border-[#b88958]">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-[#f1dfc7] text-[#8b5e34]">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25M21 7.5v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                                        </svg>
                                    </div>

                                    <div class="flex-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="font-semibold text-gray-950">Thanh toán khi nhận hàng</p>
                                                <p class="mt-1 text-xs leading-5 text-gray-500">
                                                    Thanh toán bằng tiền mặt khi nhận hàng.
                                                </p>
                                            </div>

                                            <span class="mt-1 flex h-5 w-5 items-center justify-center rounded-full border border-gray-300 bg-white
                                                             peer-checked:border-[#8b5e34]">
                                                <span class="hidden h-2.5 w-2.5 rounded-full bg-[#8b5e34] group-has-[:checked]:block"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </label>

                            {{-- TPBank --}}
                            <label class="group relative cursor-pointer">
                                <input type="radio" name="payment_method" value="tpbank"
                                    class="peer sr-only"
                                    {{ old('payment_method') == 'tpbank' ? 'checked' : '' }}>

                                <div class="flex min-h-[112px] items-center gap-4 rounded-2xl border border-gray-200 bg-white p-4 transition
                                                peer-checked:border-[#b88958] peer-checked:bg-[#fbf4ea] peer-checked:shadow-[0_12px_30px_rgba(184,137,88,0.16)]
                                                hover:border-[#b88958]">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-purple-50 text-purple-700">
                                        <span class="text-sm font-bold">TP</span>
                                    </div>

                                    <div class="flex-1">
                                        <div class="flex items-start justify-between gap-3">
                                            <div>
                                                <p class="font-semibold text-gray-950">
                                                    Chuyển khoản TPBank bằng mã QR
                                                </p>
                                                <p class="mt-1 text-xs leading-5 text-gray-500">
                                                    Quét mã QR để thanh toán.
                                                </p>
                                            </div>

                                            <span class="mt-1 flex h-5 w-5 items-center justify-center rounded-full border border-gray-300 bg-white
                                                             peer-checked:border-[#8b5e34]">
                                                <span class="hidden h-2.5 w-2.5 rounded-full bg-[#8b5e34] group-has-[:checked]:block"></span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>

                        @error('payment_method')
                        <p class="mt-3 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Button --}}
                    <button type="submit"
                        class="mt-6 flex w-full items-center justify-center gap-3 rounded-2xl bg-[#9a6a3a] px-6 py-4 text-base font-semibold text-white shadow-[0_16px_30px_rgba(154,106,58,0.26)] transition hover:bg-[#81562f] active:scale-[0.99]">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12A1.125 1.125 0 0119.75 21.75H4.25a1.125 1.125 0 01-1.119-1.243l1.263-12A1.125 1.125 0 015.513 7.5h12.974a1.125 1.125 0 011.119 1.007z" />
                        </svg>
                        Đặt hàng
                    </button>
                </form>

                {{-- Trust badges --}}
                <div class="mt-5 grid grid-cols-1 gap-4 rounded-3xl border border-gray-200 bg-white p-5 shadow-[0_12px_35px_rgba(15,23,42,0.06)] sm:grid-cols-3">
                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#f5eee4] text-[#8b5e34]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.75c0 5.592 3.824 10.29 9 11.623 5.176-1.333 9-6.031 9-11.623 0-1.305-.208-2.56-.598-3.75A11.959 11.959 0 0112 2.714z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-950">Thanh toán an toàn</p>
                            <p class="text-xs text-gray-500">Bảo mật thông tin</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#f5eee4] text-[#8b5e34]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.125-.504 1.125-1.125V15.75M2.25 14.25V6.375c0-.621.504-1.125 1.125-1.125h9.75c.621 0 1.125.504 1.125 1.125v12.375m-12-4.5h12m0 0h2.25l3.75 3.75v.75" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-950">Giao hàng nhanh</p>
                            <p class="text-xs text-gray-500">Giao toàn quốc</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-[#f5eee4] text-[#8b5e34]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 18.75h-9m9 0a3.75 3.75 0 01-9 0m9 0V8.25a4.5 4.5 0 10-9 0v10.5m9 0H18a2.25 2.25 0 002.25-2.25v-5.25A2.25 2.25 0 0018 9h-1.5m-9 9.75H6A2.25 2.25 0 013.75 16.5v-5.25A2.25 2.25 0 016 9h1.5" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-950">Sản phẩm chính hãng</p>
                            <p class="text-xs text-gray-500">Cam kết chất lượng</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right: Order summary --}}
            <div class="lg:col-span-5">
                <div class="sticky top-6 rounded-3xl border border-gray-200 bg-white p-5 shadow-[0_18px_45px_rgba(15,23,42,0.08)] sm:p-7">
                    <div class="mb-5 flex items-center gap-3">
                        <div class="flex h-10 w-10 items-center justify-center rounded-2xl bg-[#f5eee4] text-[#8b5e34]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12A1.125 1.125 0 0119.75 21.75H4.25a1.125 1.125 0 01-1.119-1.243l1.263-12A1.125 1.125 0 015.513 7.5h12.974a1.125 1.125 0 011.119 1.007z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold text-gray-950">Thông tin đơn hàng</h2>
                            <p class="text-sm text-gray-500">{{ count($cart) }} sản phẩm trong giỏ hàng</p>
                        </div>
                    </div>

                    <div class="divide-y divide-gray-100">
                        @foreach ($cart as $item)
                        @php
                        $lineTotal = $item['price'] * $item['quantity'];
                        $total += $lineTotal;
                        @endphp

                        <div class="flex gap-4 py-4">
                            <div class="h-24 w-20 shrink-0 overflow-hidden rounded-2xl bg-gray-100">
                                @if (!empty($item['image']))
                                <img src="{{ asset('storage/products/' . $item['image']) }}"
                                    alt="{{ $item['proname'] }}"
                                    class="h-full w-full object-cover">
                                @else
                                <div class="flex h-full w-full items-center justify-center bg-[#f5eee4] text-xs font-medium text-[#8b5e34]">
                                    Fashion
                                </div>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-4">
                                    <div>
                                        <h3 class="line-clamp-2 text-[11px] font-medium leading-4 text-gray-950">
                                            {{ $item['proname'] }}
                                        </h3>
                                        <div class="mt-1 flex flex-wrap gap-x-3 gap-y-1 text-xs text-gray-500">
                                            @if (!empty($item['size']))
                                            <span>Size: {{ $item['size'] }}</span>
                                            @endif

                                            @if (!empty($item['color']))
                                            <span>Màu: {{ $item['color'] }}</span>
                                            @endif
                                        </div>

                                        <span class="mt-2 inline-flex rounded-lg border border-gray-200 bg-white px-2.5 py-1 text-xs font-medium text-gray-600">
                                            SL: {{ $item['quantity'] }}
                                        </span>
                                    </div>

                                    <p class="shrink-0 text-sm font-semibold text-gray-950">
                                        {{ number_format($lineTotal) }}đ
                                    </p>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-5 space-y-3 border-t border-gray-100 pt-5">
                        <div class="flex items-center justify-between text-sm text-gray-600">
                            <span>Tạm tính</span>
                            <span class="font-medium text-gray-900">{{ number_format($total) }}đ</span>
                        </div>

                        <div class="flex items-center justify-between text-sm text-gray-600">
                            <span>Phí vận chuyển</span>
                            <span class="font-medium text-gray-900">0đ</span>
                        </div>

                        <div class="flex items-center justify-between border-t border-gray-100 pt-4">
                            <span class="text-lg font-semibold text-gray-950">Tổng tiền</span>
                            <span class="text-2xl font-bold text-red-500">
                                {{ number_format($total) }}đ
                            </span>
                        </div>
                    </div>
                </div>

                <div class="mt-5 rounded-3xl border border-[#ead8c1] bg-[#fff8ef] p-5">
                    <div class="flex gap-3">
                        <div class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-2xl bg-white text-red-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
                            </svg>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-950">Cảm ơn bạn đã lựa chọn cửa hàng.</p>
                            <p class="mt-1 text-sm leading-6 text-gray-500">
                                Chúng tôi sẽ xử lý đơn hàng của bạn trong thời gian sớm nhất!
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection