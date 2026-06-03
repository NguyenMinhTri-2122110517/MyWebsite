@extends('client.layout.app')

@section('title', 'Chi tiết đơn hàng')

@section('content')
@php
    $statusLabel = fn($status) => match($status) {
        'processing' => 'Đang xử lý',
        'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
        default => 'Chờ xử lý',
    };

    $paymentLabel = fn($status) => $status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán';

    $subtotal = $order->items->sum(fn($item) => $item->price * $item->quantity);
    $shippingFee = max($order->total_amount - $subtotal, 0);
    $discount = 0;

    $currentStep = match($order->status) {
        'processing' => 3,
        'shipping' => 4,
        'completed' => 5,
        'cancelled' => 0,
        default => 1,
    };

    $steps = [
        ['label' => 'Đã đặt hàng', 'time' => $order->created_at?->format('d/m/Y H:i')],
        ['label' => 'Đã xác nhận', 'time' => $currentStep >= 2 ? $order->created_at?->format('d/m/Y H:i') : 'Chưa bắt đầu'],
        ['label' => 'Đang xử lý', 'time' => $currentStep >= 3 ? $order->created_at?->format('d/m/Y H:i') : 'Chưa bắt đầu'],
        ['label' => 'Đang giao', 'time' => $currentStep >= 4 ? $order->updated_at?->format('d/m/Y H:i') : 'Chưa bắt đầu'],
        ['label' => 'Hoàn tất', 'time' => $currentStep >= 5 ? $order->updated_at?->format('d/m/Y H:i') : 'Chưa bắt đầu'],
    ];

    $productImage = function ($product) {
        $image = $product->thumbnail
            ?? $product->image
            ?? $product->photo
            ?? null;

        if (!$image) {
            return null;
        }

        if (str_starts_with($image, 'http')) {
            return $image;
        }

        return asset('storage/products/' . $image);
    };
@endphp

<section class="bg-[#f8fafc] py-10">
    <div class="mx-auto max-w-[1320px] px-4">

        {{-- Header --}}
        <div class="mb-5 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="mb-3 flex items-center gap-2 text-[13px] text-slate-500">
                    <a href="{{ route('home') }}" class="hover:text-slate-950">Trang chủ</a>
                    <span>›</span>
                    <span>Tài khoản</span>
                    <span>›</span>
                    <a href="{{ route('client.order.index') }}" class="hover:text-slate-950">Đơn hàng</a>
                    <span>›</span>
                    <span class="font-medium text-slate-800">Chi tiết đơn hàng</span>
                </div>

                <h1 class="text-[30px] font-bold leading-tight tracking-tight text-[#0b1324] md:text-[34px]">
    Chi tiết đơn hàng #{{ $order->order_code }}
</h1>

                <p class="mt-2 text-[15px] text-slate-500">
                    Theo dõi chi tiết trạng thái và thông tin đơn hàng của bạn.
                </p>
            </div>

            <a href="{{ route('client.order.index') }}"
               class="inline-flex h-11 items-center justify-center gap-2 rounded-lg border border-slate-400 bg-white px-5 text-sm font-semibold text-slate-800 transition hover:border-[#071226] hover:bg-[#071226] hover:text-white">
                ☰
                Danh sách đơn hàng
            </a>
        </div>

        {{-- Progress --}}
        <div class="mb-4 rounded-xl border border-slate-200 bg-white px-8 py-6 shadow-sm">
            <div class="grid gap-6 md:grid-cols-5">
                @foreach($steps as $index => $step)
                    @php
                        $number = $index + 1;
                        $done = $currentStep >= $number && $currentStep !== 0;
                        $active = $currentStep === $number;
                    @endphp

                    <div class="relative flex flex-col items-center text-center">
                        @if(!$loop->last)
                            <div class="absolute left-1/2 top-6 hidden h-[2px] w-full md:block {{ $done ? 'bg-[#071226]' : 'border-t-2 border-dashed border-slate-300' }}"></div>
                        @endif

                        <div class="relative z-10 flex h-12 w-12 items-center justify-center rounded-full border-4 border-white shadow-md
                            {{ $active ? 'bg-blue-600 text-white' : ($done ? 'bg-[#071226] text-white' : 'bg-slate-100 text-slate-400') }}">
                            @if($number === 1)
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M6.75 3.75h10.5A2.25 2.25 0 0 1 19.5 6v12a2.25 2.25 0 0 1-2.25 2.25H6.75A2.25 2.25 0 0 1 4.5 18V6a2.25 2.25 0 0 1 2.25-2.25Z"/>
                                </svg>
                            @elseif($number === 2)
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/>
                                </svg>
                            @elseif($number === 3)
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 6h11M9 12h11M9 18h11M4 6h.01M4 12h.01M4 18h.01"/>
                                </svg>
                            @elseif($number === 4)
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7h11v8H3V7Zm11 3h4l3 3v2h-7v-5ZM7 19a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm10 0a2 2 0 1 0 0-4 2 2 0 0 0 0 4Z"/>
                                </svg>
                            @else
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m20 7.5-8-4.5-8 4.5m16 0-8 4.5m8-4.5v9l-8 4.5m0-9L4 7.5m8 4.5v9"/>
                                </svg>
                            @endif
                        </div>

                        <h3 class="mt-3 text-sm font-bold {{ $active ? 'text-blue-700' : 'text-[#0b1324]' }}">
                            {{ $step['label'] }}
                        </h3>

                        <p class="mt-1 text-xs text-slate-500">
                            {{ $step['time'] }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Info cards --}}
        <div class="mb-4 grid gap-4 lg:grid-cols-12">
            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-3">
                <h2 class="mb-4 flex items-center gap-2 text-[17px] font-bold text-[#0b1324]">
                    <span>♙</span>
                    Thông tin khách hàng
                </h2>

                <div class="space-y-3 text-[14px] text-slate-700">
                    <p><span class="font-bold text-[#0b1324]">Họ và tên:</span> {{ $order->customer->fullname ?? '' }}</p>
                    <p><span class="font-bold text-[#0b1324]">Điện thoại:</span> {{ $order->customer->phone ?? '' }}</p>
                    <p><span class="font-bold text-[#0b1324]">Email:</span> {{ $order->customer->email ?: 'Chưa có' }}</p>
                    <p><span class="font-bold text-[#0b1324]">Địa chỉ:</span> {{ $order->customer->address ?? '' }}</p>
                    <p><span class="font-bold text-[#0b1324]">Ghi chú:</span> {{ $order->note ?: 'Không có' }}</p>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-3">
                <h2 class="mb-4 flex items-center gap-2 text-[17px] font-bold text-[#0b1324]">
                    <span>▣</span>
                    Thông tin thanh toán
                </h2>

                <div class="space-y-4 text-[14px] text-slate-700">
                    <div>
                        <p class="font-bold text-[#0b1324]">Phương thức thanh toán</p>
                        <p class="mt-1 text-[17px] font-extrabold uppercase text-blue-700">
                            {{ strtoupper($order->payment_method) }}
                        </p>
                        <p class="text-slate-500">Thanh toán qua chuyển khoản</p>
                    </div>

                    <div>
                        <p class="mb-2 font-bold text-[#0b1324]">Trạng thái thanh toán</p>

                        @if($order->payment_status === 'paid')
                            <span class="inline-flex rounded-md bg-emerald-600 px-3 py-1 text-xs font-bold text-white">
                                Đã thanh toán
                            </span>
                        @else
                            <span class="inline-flex rounded-md bg-amber-400 px-3 py-1 text-xs font-bold text-slate-950">
                                Chưa thanh toán
                            </span>
                        @endif
                    </div>

                    @if($order->payment_method === 'tpbank' && $order->payment_status !== 'paid')
                        <a href="{{ route('payment.show', $order->order_code) }}"
                           class="inline-flex rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                            Thanh toán lại
                        </a>
                    @endif
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-3">
                <h2 class="mb-4 flex items-center gap-2 text-[17px] font-bold text-[#0b1324]">
                    <span>▰</span>
                    Trạng thái đơn hàng
                </h2>

                <div class="space-y-3 text-[14px] text-slate-700">
                    <p>
                        <span class="font-bold text-[#0b1324]">Ngày đặt hàng:</span>
                        {{ $order->created_at?->format('d/m/Y H:i') }}
                    </p>

                    <p>
                        <span class="font-bold text-[#0b1324]">Trạng thái:</span>

                        @if($order->status === 'processing')
                            <span class="ml-1 rounded-md bg-blue-600 px-3 py-1 text-xs font-bold text-white">Đang xử lý</span>
                        @elseif($order->status === 'shipping')
                            <span class="ml-1 rounded-md bg-cyan-600 px-3 py-1 text-xs font-bold text-white">Đang giao</span>
                        @elseif($order->status === 'completed')
                            <span class="ml-1 rounded-md bg-emerald-600 px-3 py-1 text-xs font-bold text-white">Hoàn thành</span>
                        @elseif($order->status === 'cancelled')
                            <span class="ml-1 rounded-md bg-red-600 px-3 py-1 text-xs font-bold text-white">Đã hủy</span>
                        @else
                            <span class="ml-1 rounded-md bg-slate-500 px-3 py-1 text-xs font-bold text-white">Chờ xử lý</span>
                        @endif
                    </p>

                    <p>
                        <span class="font-bold text-[#0b1324]">Mã đơn hàng:</span>
                        <span class="rounded-md bg-blue-50 px-2 py-1 text-xs font-bold text-blue-700">
                            #{{ $order->order_code }}
                        </span>
                    </p>

                    <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-[13px] leading-5 text-blue-700">
                        Đơn hàng của bạn đang được chúng tôi xử lý. Cảm ơn bạn đã mua sắm tại My Shop!
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-3">
                <h2 class="mb-4 flex items-center gap-2 text-[17px] font-bold text-[#0b1324]">
                    <span>♧</span>
                    Tóm tắt hóa đơn
                </h2>

                <div class="space-y-3 text-[14px]">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tạm tính:</span>
                        <span class="font-medium text-slate-800">{{ number_format($subtotal) }}đ</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-slate-500">Phí vận chuyển:</span>
                        <span class="font-medium text-slate-800">{{ number_format($shippingFee) }}đ</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-slate-500">Giảm giá:</span>
                        <span class="font-medium text-slate-800">{{ number_format($discount) }}đ</span>
                    </div>

                    <div class="border-t border-slate-100 pt-4">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-[#0b1324]">Tổng cộng:</span>
                            <span class="text-[25px] font-black text-red-600">
                                {{ number_format($order->total_amount) }}đ
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Product + summary --}}
        <div class="mb-4 grid gap-4 lg:grid-cols-12">
            <div class="rounded-xl border border-slate-200 bg-white shadow-sm lg:col-span-9">
                <div class="border-b border-slate-100 px-5 py-4">
                    <h2 class="text-[17px] font-bold text-[#0b1324]">
                        Sản phẩm đã đặt
                    </h2>
                </div>

                <div class="overflow-x-auto p-5">
                    <table class="w-full min-w-[780px] text-left text-[14px]">
                        <thead>
                            <tr class="bg-slate-50 text-[12px] font-bold uppercase tracking-wide text-slate-600">
                                <th class="rounded-l-lg px-4 py-3">Sản phẩm</th>
                                <th class="px-4 py-3">Phân loại</th>
                                <th class="px-4 py-3 text-center">Số lượng</th>
                                <th class="px-4 py-3 text-right">Đơn giá</th>
                                <th class="rounded-r-lg px-4 py-3 text-right">Thành tiền</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">
                            @foreach($order->items as $item)
                                @php
                                    $img = $productImage($item->product);
                                @endphp

                                <tr>
                                    <td class="px-4 py-4">
                                        <div class="flex items-center gap-4">
                                            @if($img)
                                                <img src="{{ $img }}"
                                                     alt="{{ $item->product->proname ?? 'Sản phẩm' }}"
                                                     class="h-[76px] w-[76px] rounded-lg border border-slate-200 object-cover">
                                            @else
                                                <div class="flex h-[76px] w-[76px] items-center justify-center rounded-lg border border-slate-200 bg-slate-100 text-xs font-bold text-slate-400">
                                                    SP
                                                </div>
                                            @endif

                                            <div>
                                                <h3 class="max-w-[280px] font-bold leading-5 text-[#0b1324]">
                                                    {{ $item->product->proname ?? 'Sản phẩm' }}
                                                </h3>

                                                <p class="mt-1 text-xs text-slate-500">
                                                    SKU: SP-{{ $item->product_id }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4">
                                        <p><span class="font-semibold text-[#0b1324]">Màu:</span> Theo sản phẩm</p>
                                        <p class="mt-1"><span class="font-semibold text-[#0b1324]">Size:</span> Tiêu chuẩn</p>
                                    </td>

                                    <td class="px-4 py-4 text-center font-semibold text-[#0b1324]">
                                        {{ $item->quantity }}
                                    </td>

                                    <td class="px-4 py-4 text-right text-slate-700">
                                        {{ number_format($item->price) }}đ
                                    </td>

                                    <td class="px-4 py-4 text-right font-bold text-[#0b1324]">
                                        {{ number_format($item->price * $item->quantity) }}đ
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4 flex items-center gap-2 text-[14px] text-slate-500">
                        <span class="font-bold text-[#0b1324]">{{ $order->items->sum('quantity') }}</span>
                        sản phẩm
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-3">
                <h2 class="mb-4 text-[19px] font-bold text-[#0b1324]">
                    Tổng kết đơn hàng
                </h2>

                <div class="space-y-3 text-[14px]">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tạm tính:</span>
                        <span class="font-medium text-slate-800">{{ number_format($subtotal) }}đ</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-slate-500">Phí vận chuyển:</span>
                        <span class="font-medium text-slate-800">{{ number_format($shippingFee) }}đ</span>
                    </div>

                    <div class="flex justify-between">
                        <span class="text-slate-500">Giảm giá:</span>
                        <span class="font-medium text-slate-800">{{ number_format($discount) }}đ</span>
                    </div>

                    <div class="border-t border-slate-100 pt-4">
                        <div class="flex items-center justify-between">
                            <span class="font-bold text-[#0b1324]">Tổng cộng:</span>
                            <span class="text-[25px] font-black text-red-600">
                                {{ number_format($order->total_amount) }}đ
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Support box --}}
        <div class="grid gap-4 rounded-xl border border-slate-200 bg-white p-4 shadow-sm md:grid-cols-3">
            <div class="flex items-center gap-4 border-slate-100 md:border-r">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xl text-[#0b1324]">
                    🛡
                </div>
                <div>
                    <h3 class="font-bold text-[#0b1324]">Thanh toán an toàn</h3>
                    <p class="mt-1 text-[13px] leading-5 text-slate-500">
                        Thông tin thanh toán của bạn được bảo mật tuyệt đối.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4 border-slate-100 md:border-r">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xl text-[#0b1324]">
                    📦
                </div>
                <div>
                    <h3 class="font-bold text-[#0b1324]">Đổi trả dễ dàng</h3>
                    <p class="mt-1 text-[13px] leading-5 text-slate-500">
                        Đổi trả trong 7 ngày nếu sản phẩm lỗi hoặc không đúng mô tả.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xl text-[#0b1324]">
                    🎧
                </div>
                <div>
                    <h3 class="font-bold text-[#0b1324]">Hỗ trợ tận tâm</h3>
                    <p class="mt-1 text-[13px] leading-5 text-slate-500">
                        Đội ngũ CSKH luôn sẵn sàng hỗ trợ bạn 24/7.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection