@extends('client.layout.app')

@section('title', 'Theo dõi đơn hàng')

@section('content')
@php
    $paymentLabel = fn($status) => $status === 'paid' ? 'Đã thanh toán' : 'Chưa thanh toán';

    $paymentClass = fn($status) => $status === 'paid'
        ? 'border-emerald-200 bg-emerald-50 text-emerald-700'
        : 'border-orange-200 bg-orange-50 text-orange-600';

    $statusLabel = fn($status) => match($status) {
        'processing' => 'Đang xử lý',
        'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
        default => 'Chờ xử lý',
    };

    $statusClass = fn($status) => match($status) {
        'processing' => 'border-blue-200 bg-blue-50 text-blue-700',
        'shipping' => 'border-cyan-200 bg-cyan-50 text-cyan-700',
        'completed' => 'border-emerald-200 bg-emerald-50 text-emerald-700',
        'cancelled' => 'border-red-200 bg-red-50 text-red-700',
        default => 'border-slate-200 bg-slate-100 text-slate-600',
    };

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

<section class="bg-[#f4f6f9] py-6 lg:py-8">
    <div class="mx-auto max-w-[1500px] px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb + title --}}
        <div class="mb-7 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <div class="mb-3 flex items-center gap-2 text-[13px] text-slate-500">
                    <a href="{{ route('home') }}" class="hover:text-slate-950">Trang chủ</a>
                    <span>›</span>
                    <span>Tài khoản</span>
                    <span>›</span>
                    <span class="font-medium text-slate-800">Theo dõi đơn hàng</span>
                </div>

                <h1 class="font-serif text-[34px] font-bold leading-tight text-[#0b1324]">
                    Theo dõi đơn hàng
                </h1>

                <p class="mt-2 text-[15px] text-slate-500">
                    Theo dõi trạng thái và chi tiết các đơn hàng của bạn.
                </p>
            </div>

            <a href="{{ route('home') }}"
               class="inline-flex h-12 items-center justify-center gap-3 rounded-lg bg-[#071226] px-6 text-[15px] font-semibold text-white shadow-lg shadow-slate-900/10 transition hover:bg-[#111d33]">
                Tiếp tục mua sắm
                <span class="text-lg">→</span>
            </a>
        </div>

        {{-- Success payment --}}
        @if(request('payment') === 'success')
            <div class="mb-6 overflow-hidden rounded-xl border border-emerald-200 bg-gradient-to-r from-emerald-50 via-emerald-50 to-white p-5 shadow-sm">
                <div class="flex items-center justify-between gap-5">
                    <div class="flex items-center gap-5">
                        <div class="flex h-[52px] w-[52px] shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white shadow-lg shadow-emerald-200">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m5 13 4 4L19 7"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-[18px] font-bold text-emerald-800">
                                Thanh toán thành công!
                            </h2>
                            <p class="mt-1 text-[15px] text-emerald-700">
                                Đơn hàng của bạn đã được cập nhật. Bạn có thể theo dõi trạng thái bên dưới.
                            </p>
                        </div>
                    </div>

                    <div class="hidden text-emerald-100 lg:block">
                        <svg class="h-20 w-20" fill="none" stroke="currentColor" stroke-width="1.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 8.25V6a5.25 5.25 0 0 1 10.5 0v2.25"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 8.25h15l-1.2 12H5.7l-1.2-12Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="m9 15 2 2 4-5"/>
                        </svg>
                    </div>
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                {{ session('error') }}
            </div>
        @endif

        {{-- Filter --}}
        <form method="GET"
              action="{{ route('client.order.index') }}"
              class="mb-8 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="grid gap-5 xl:grid-cols-[1.45fr_1.05fr_1.15fr_180px] xl:items-end">

                {{-- Search --}}
                <div>
                    <label class="mb-2 block text-[13px] font-semibold text-slate-500">
                        Tìm kiếm mã đơn hàng
                    </label>

                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.3-4.3M10.5 18a7.5 7.5 0 1 1 0-15 7.5 7.5 0 0 1 0 15Z"/>
                            </svg>
                        </span>

                        <input type="text"
                               name="keyword"
                               value="{{ request('keyword') }}"
                               placeholder="Nhập mã đơn hàng (ví dụ: DHJUYG...)"
                               class="h-12 w-full rounded-lg border border-slate-200 bg-white pl-12 pr-4 text-[15px] text-slate-700 outline-none transition placeholder:text-slate-400 focus:border-[#071226] focus:ring-4 focus:ring-slate-100">
                    </div>
                </div>

                {{-- Status --}}
                <div>
                    <label class="mb-2 block text-[13px] font-semibold text-slate-500">
                        Trạng thái đơn hàng
                    </label>

                    <select name="status"
                            class="h-12 w-full rounded-lg border border-slate-200 bg-white px-4 text-[15px] text-slate-700 outline-none transition focus:border-[#071226] focus:ring-4 focus:ring-slate-100">
                        <option value="">Tất cả trạng thái</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Chờ xử lý</option>
                        <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Đang xử lý</option>
                        <option value="shipping" {{ request('status') === 'shipping' ? 'selected' : '' }}>Đang giao</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Hoàn thành</option>
                        <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Đã hủy</option>
                    </select>
                </div>

                {{-- Date range --}}
                <div>
                    <label class="mb-2 block text-[13px] font-semibold text-slate-500">
                        Khoảng thời gian
                    </label>

                    <div class="grid grid-cols-2 gap-3">
                        <input type="date"
                               name="date_from"
                               value="{{ request('date_from') }}"
                               class="h-12 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-[14px] text-slate-700 outline-none transition focus:border-[#071226] focus:ring-4 focus:ring-slate-100">

                        <input type="date"
                               name="date_to"
                               value="{{ request('date_to') }}"
                               class="h-12 min-w-0 rounded-lg border border-slate-200 bg-white px-3 text-[14px] text-slate-700 outline-none transition focus:border-[#071226] focus:ring-4 focus:ring-slate-100">
                    </div>
                </div>

                {{-- Button --}}
                <div>
                    <button type="submit"
                            class="flex h-12 w-full items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-[#071226] px-5 text-[15px] font-semibold text-white shadow-lg shadow-slate-900/10 transition hover:bg-[#111d33]">
                        <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18M7 12h10M10 19h4"/>
                        </svg>
                        <span>Lọc kết quả</span>
                    </button>
                </div>
            </div>

            @if(request()->hasAny(['keyword', 'status', 'date_from', 'date_to']))
                <a href="{{ route('client.order.index') }}"
                   class="mt-5 inline-block text-sm font-medium text-slate-500 hover:text-slate-900">
                    Xóa bộ lọc
                </a>
            @endif
        </form>

        {{-- Orders --}}
        @if($orders->isEmpty())
            <div class="rounded-xl border border-slate-200 bg-white p-12 text-center shadow-sm">
                <h2 class="text-xl font-bold text-slate-900">
                    Bạn chưa có đơn hàng nào.
                </h2>

                <p class="mt-2 text-sm text-slate-500">
                    Hãy tiếp tục mua sắm để chọn những sản phẩm thời trang yêu thích.
                </p>

                <a href="{{ route('home') }}"
                   class="mt-6 inline-flex rounded-lg bg-[#071226] px-6 py-3 text-sm font-semibold text-white hover:bg-[#111d33]">
                    Mua sắm ngay
                </a>
            </div>
        @else
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="border-b border-slate-100 px-7 py-6">
                    <h2 class="font-serif text-[24px] font-bold text-[#0b1324]">
                        Danh sách đơn hàng ({{ $orders->total() }})
                    </h2>
                </div>

                {{-- Desktop table --}}
                <div class="hidden xl:block overflow-x-auto">
                    <div class="min-w-[1120px]">

                        {{-- Header --}}
                        <div class="grid grid-cols-[330px_150px_140px_180px_170px_150px] border-b border-slate-100 bg-white px-6 py-4 text-[12px] font-bold uppercase tracking-wide text-slate-500">
                            <div>Đơn hàng</div>
                            <div class="text-center">Ngày đặt</div>
                            <div class="text-center">Tổng tiền</div>
                            <div class="text-center">Thanh toán</div>
                            <div class="text-center">Trạng thái</div>
                            <div class="text-center">Chi tiết</div>
                        </div>

                        {{-- Rows --}}
                        <div class="divide-y divide-slate-100">
                            @foreach($orders as $order)
                                @php
                                    $firstItems = $order->items->take(2);
                                    $moreCount = max($order->items->count() - 2, 0);
                                    $isNewest = $loop->first && $orders->currentPage() === 1;
                                @endphp

                                <div class="relative grid min-h-[112px] grid-cols-[330px_150px_140px_180px_170px_150px] items-center px-6 py-5 transition hover:bg-slate-50 {{ $isNewest ? 'bg-[#fff8ed]' : 'bg-white' }}">

                                    @if($isNewest)
                                        <div class="absolute left-0 top-0 h-full w-1 bg-[#c47a25]"></div>
                                    @endif

                                    {{-- Order info --}}
                                    <div class="flex min-w-0 items-center gap-4">
                                        <div class="flex shrink-0 -space-x-3">
                                            @foreach($firstItems as $item)
                                                @php
                                                    $img = $productImage($item->product);
                                                @endphp

                                                @if($img)
                                                    <img src="{{ $img }}"
                                                         alt="{{ $item->product->proname ?? 'Sản phẩm' }}"
                                                         class="h-[64px] w-[64px] rounded-lg border-2 border-white object-cover shadow-sm">
                                                @else
                                                    <div class="flex h-[64px] w-[64px] items-center justify-center rounded-lg border-2 border-white bg-slate-100 text-xs font-bold text-slate-400 shadow-sm">
                                                        SP
                                                    </div>
                                                @endif
                                            @endforeach

                                            @if($moreCount > 0)
                                                <div class="flex h-[64px] w-[64px] items-center justify-center rounded-lg border-2 border-white bg-white text-xs font-bold text-slate-700 shadow-sm">
                                                    +{{ $moreCount }}
                                                </div>
                                            @endif
                                        </div>

                                        <div class="min-w-0">
                                            <div class="flex items-center gap-2">
                                                <p class="truncate text-[16px] font-extrabold text-[#0b1324]">
                                                    {{ $order->order_code }}
                                                </p>

                                                @if($isNewest)
                                                    <span class="shrink-0 rounded-md bg-[#ffe2b8] px-3 py-1 text-xs font-semibold text-[#9a5b12]">
                                                        Mới nhất
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="mt-1 text-[13px] text-slate-500">
                                                {{ $order->items->sum('quantity') }} sản phẩm
                                            </p>
                                        </div>
                                    </div>

                                    {{-- Date --}}
                                    <div class="whitespace-nowrap text-center text-[14px] text-slate-700">
                                        {{ $order->created_at?->format('d/m/Y H:i') }}
                                    </div>

                                    {{-- Total --}}
                                    <div class="whitespace-nowrap text-center text-[17px] font-extrabold text-red-600">
                                        {{ number_format($order->total_amount) }}đ
                                    </div>

                                    {{-- Payment --}}
                                    <div class="text-center">
                                        <span class="inline-flex min-w-[135px] items-center justify-center gap-1 whitespace-nowrap rounded-md border px-3 py-1.5 text-xs font-bold {{ $paymentClass($order->payment_status) }}">
                                            @if($order->payment_status === 'paid')
                                                ✓
                                            @else
                                                !
                                            @endif
                                            {{ $paymentLabel($order->payment_status) }}
                                        </span>

                                        <p class="mt-1 text-xs uppercase text-slate-500">
                                            {{ strtoupper($order->payment_method) }}
                                        </p>
                                    </div>

                                    {{-- Status --}}
                                    <div class="text-center">
                                        <span class="inline-flex min-w-[96px] items-center justify-center whitespace-nowrap rounded-md border px-3 py-1.5 text-xs font-bold {{ $statusClass($order->status) }}">
                                            {{ $statusLabel($order->status) }}
                                        </span>

                                        @if($order->status === 'processing')
                                            <p class="mt-1 whitespace-nowrap text-[11px] text-slate-500">
                                                Dự kiến giao: {{ $order->created_at?->copy()->addDays(2)->format('d/m/Y') }}
                                            </p>
                                        @elseif(!in_array($order->status, ['completed', 'cancelled']))
                                            <p class="mt-1 whitespace-nowrap text-[11px] text-slate-500">
                                                Chúng tôi sẽ xác nhận
                                            </p>
                                        @endif
                                    </div>

                                    {{-- Detail --}}
                                    <div class="text-center">
                                        <a href="{{ route('client.order.show', $order->order_code) }}"
                                           class="inline-flex h-11 min-w-[118px] items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-800 transition hover:border-[#071226] hover:bg-[#071226] hover:text-white">
                                            Xem chi tiết
                                            <span>›</span>
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Tablet / Mobile card layout --}}
                <div class="divide-y divide-slate-100 xl:hidden">
                    @foreach($orders as $order)
                        @php
                            $firstItem = $order->items->first();
                            $img = $firstItem ? $productImage($firstItem->product) : null;
                            $isNewest = $loop->first && $orders->currentPage() === 1;
                        @endphp

                        <div class="relative p-5 {{ $isNewest ? 'bg-[#fff8ed]' : 'bg-white' }}">
                            @if($isNewest)
                                <div class="absolute left-0 top-0 h-full w-1 bg-[#c47a25]"></div>
                            @endif

                            <div class="flex gap-4">
                                @if($img)
                                    <img src="{{ $img }}"
                                         alt="Sản phẩm"
                                         class="h-20 w-20 shrink-0 rounded-lg object-cover shadow-sm">
                                @else
                                    <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-xs font-bold text-slate-400">
                                        SP
                                    </div>
                                @endif

                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="font-extrabold text-[#0b1324]">
                                            {{ $order->order_code }}
                                        </h3>

                                        @if($isNewest)
                                            <span class="rounded-md bg-[#ffe2b8] px-2.5 py-1 text-xs font-semibold text-[#9a5b12]">
                                                Mới nhất
                                            </span>
                                        @endif
                                    </div>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $order->items->sum('quantity') }} sản phẩm
                                    </p>

                                    <div class="mt-4 grid gap-3 text-sm sm:grid-cols-2">
                                        <div>
                                            <p class="text-xs font-semibold uppercase text-slate-400">Ngày đặt</p>
                                            <p class="mt-1 text-slate-700">
                                                {{ $order->created_at?->format('d/m/Y H:i') }}
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs font-semibold uppercase text-slate-400">Tổng tiền</p>
                                            <p class="mt-1 font-extrabold text-red-600">
                                                {{ number_format($order->total_amount) }}đ
                                            </p>
                                        </div>

                                        <div>
                                            <p class="text-xs font-semibold uppercase text-slate-400">Thanh toán</p>
                                            <span class="mt-1 inline-flex rounded-md border px-3 py-1 text-xs font-bold {{ $paymentClass($order->payment_status) }}">
                                                {{ $paymentLabel($order->payment_status) }}
                                            </span>
                                        </div>

                                        <div>
                                            <p class="text-xs font-semibold uppercase text-slate-400">Trạng thái</p>
                                            <span class="mt-1 inline-flex rounded-md border px-3 py-1 text-xs font-bold {{ $statusClass($order->status) }}">
                                                {{ $statusLabel($order->status) }}
                                            </span>
                                        </div>
                                    </div>

                                    @if($order->status === 'processing')
                                        <p class="mt-3 text-xs text-slate-500">
                                            Dự kiến giao: {{ $order->created_at?->copy()->addDays(2)->format('d/m/Y') }}
                                        </p>
                                    @elseif(!in_array($order->status, ['completed', 'cancelled']))
                                        <p class="mt-3 text-xs text-slate-500">
                                            Chúng tôi sẽ xác nhận
                                        </p>
                                    @endif

                                    <a href="{{ route('client.order.show', $order->order_code) }}"
                                       class="mt-4 inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 px-4 text-sm font-semibold text-slate-800 transition hover:border-[#071226] hover:bg-[#071226] hover:text-white">
                                        Xem chi tiết
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="mt-6">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</section>
@endsection