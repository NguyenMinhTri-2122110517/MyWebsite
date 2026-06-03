@extends('client.layout.app')

@section('title', 'Thông tin thanh toán')

@section('content')
<section class="py-5">
    <div class="container px-4 px-lg-5">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card shadow-sm">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">
                            {{ $payment['title'] }}
                        </h4>
                    </div>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-7">
                                <h5>Thông tin đơn hàng</h5>

                                <table class="table table-bordered">
                                    <tr>
                                        <th style="width: 180px">Mã đơn hàng</th>
                                        <td>{{ $order->order_code }}</td>
                                    </tr>

                                    <tr>
                                        <th>Khách hàng</th>
                                        <td>{{ $order->customer->fullname ?? 'Khách hàng' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Số điện thoại</th>
                                        <td>{{ $order->customer->phone ?? '' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Địa chỉ</th>
                                        <td>{{ $order->customer->address ?? '' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Tổng tiền</th>
                                        <td class="fs-5 fw-bold text-danger">
                                            {{ number_format($order->total_amount) }}đ
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Nội dung thanh toán</th>
                                        <td>
                                            <strong>{{ $payment['content'] }}</strong>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Trạng thái thanh toán</th>
                                        <td>
                                            @if($order->payment_status === 'paid')
                                                <span id="paymentStatusBadge" class="badge bg-success">
                                                    Đã thanh toán
                                                </span>
                                            @else
                                                <span id="paymentStatusBadge" class="badge bg-warning text-dark">
                                                    Chưa thanh toán
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                </table>

                                @if(!empty($payment['account_number']))
                                    <h5 class="mt-4">Thông tin nhận tiền</h5>

                                    <table class="table table-bordered">
                                        @if(!empty($payment['bank_code']))
                                            <tr>
                                                <th>Ngân hàng</th>
                                                <td>{{ $payment['bank_code'] }}</td>
                                            </tr>
                                        @endif

                                        <tr>
                                            <th>Số tài khoản</th>
                                            <td>{{ $payment['account_number'] }}</td>
                                        </tr>

                                        <tr>
                                            <th>Chủ tài khoản</th>
                                            <td>{{ $payment['account_name'] }}</td>
                                        </tr>
                                    </table>
                                @endif
                            </div>

                            <div class="col-md-5 text-center">
                                @if(!empty($payment['qr_url']))
                                    <p class="fw-bold">Quét mã để chuyển khoản</p>

                                    <img
                                        src="{{ $payment['qr_url'] }}"
                                        alt="QR thanh toán"
                                        class="img-fluid border rounded p-2"
                                        style="max-width: 280px;"
                                    >
                                @endif

                                <div class="alert alert-warning mt-3 text-start">
                                    Vui lòng chuyển đúng số tiền và nhập đúng nội dung:
                                    <br>
                                    <strong>{{ $payment['content'] }}</strong>
                                    <br>
                                    Hệ thống sẽ tự động cập nhật đơn hàng nếu webhook SePay nhận được giao dịch hợp lệ.
                                </div>

                                @if($order->payment_method === 'tpbank' && $order->payment_status !== 'paid')
                                    <div id="paymentCheckingBox" class="alert alert-info mt-3 text-start">
                                        Hệ thống đang tự động kiểm tra trạng thái thanh toán.
                                        Sau khi thanh toán thành công, hệ thống sẽ hiển thị thông báo và chuyển bạn sang trang theo dõi đơn hàng.
                                    </div>
                                @endif
                            </div>
                        </div>

                        <h5 class="mt-4">Sản phẩm đã đặt</h5>

                        <table class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Sản phẩm</th>
                                    <th>Số lượng</th>
                                    <th>Giá</th>
                                    <th>Thành tiền</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($order->items as $item)
                                    <tr>
                                        <td>{{ $item->product->proname ?? 'Sản phẩm' }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>{{ number_format($item->price) }}đ</td>
                                        <td>{{ number_format($item->price * $item->quantity) }}đ</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mt-3">
                            <a href="{{ route('client.order.index') }}" class="btn btn-primary">
                                Theo dõi đơn hàng
                            </a>

                            <a href="{{ route('home') }}" class="btn btn-outline-secondary ms-2">
                                Về trang chủ
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Intro thanh toán thành công - TailwindCSS --}}
        <div id="paymentSuccessIntro"
             class="fixed inset-0 z-[99999] hidden items-center justify-center bg-slate-950/70 px-4 backdrop-blur-sm">

            <div id="paymentSuccessBox"
                 class="w-full max-w-md scale-95 rounded-[28px] bg-white p-8 text-center shadow-2xl transition-all duration-300">

                <div class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-green-500 shadow-lg shadow-green-500/30">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="h-14 w-14 text-white"
                         fill="none"
                         viewBox="0 0 24 24"
                         stroke="currentColor"
                         stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                </div>

                <h2 class="mb-3 text-2xl font-bold text-gray-900">
                    Bạn đã thanh toán thành công!
                </h2>

                <p class="mb-2 text-base leading-7 text-gray-600">
                    Đơn hàng
                    <span class="font-bold text-gray-900">{{ $order->order_code }}</span>
                    đã được cập nhật trạng thái thanh toán.
                </p>

                <p class="mb-7 text-sm text-gray-500">
                    Bấm OK để chuyển sang trang theo dõi đơn hàng.
                </p>

                <button type="button"
                        id="goToOrderTrackingBtn"
                        class="w-full rounded-2xl bg-green-600 px-6 py-3.5 text-base font-bold text-white shadow-lg shadow-green-600/25 transition hover:bg-green-700 active:scale-[0.98]">
                    OK
                </button>
            </div>
        </div>
    </div>
</section>
@endsection

@section('scripts')
@if($order->payment_method === 'tpbank')
<script>
    const paymentStatusUrl = "{{ route('payment.status', $order->order_code) }}";
    const orderTrackingUrl = "{{ route('client.order.index', ['payment' => 'success']) }}";
    const currentPaymentStatus = "{{ $order->payment_status }}";

    let paymentSuccessHandled = false;
    let paymentInterval = null;

    function updatePaymentBadge() {
        const paymentBadge = document.getElementById("paymentStatusBadge");
        const paymentCheckingBox = document.getElementById("paymentCheckingBox");

        if (paymentBadge) {
            paymentBadge.className = "badge bg-success";
            paymentBadge.innerText = "Đã thanh toán";
        }

        if (paymentCheckingBox) {
            paymentCheckingBox.className = "alert alert-success mt-3 text-start";
            paymentCheckingBox.innerText = "Thanh toán thành công. Vui lòng bấm OK để chuyển sang trang theo dõi đơn hàng.";
        }
    }

    function showPaymentSuccessIntro(redirectUrl) {
        if (paymentSuccessHandled) {
            return;
        }

        paymentSuccessHandled = true;

        if (paymentInterval) {
            clearInterval(paymentInterval);
        }

        updatePaymentBadge();

        const introElement = document.getElementById("paymentSuccessIntro");
        const introBox = document.getElementById("paymentSuccessBox");
        const okButton = document.getElementById("goToOrderTrackingBtn");

        if (!introElement || !okButton) {
            window.location.href = redirectUrl || orderTrackingUrl;
            return;
        }

        introElement.classList.remove("hidden");
        introElement.classList.add("flex");

        setTimeout(function () {
            if (introBox) {
                introBox.classList.remove("scale-95");
                introBox.classList.add("scale-100");
            }
        }, 50);

        okButton.onclick = function () {
            window.location.href = redirectUrl || orderTrackingUrl;
        };
    }

    async function checkPaymentStatus() {
        try {
            const response = await fetch(paymentStatusUrl, {
                method: "GET",
                headers: {
                    "Accept": "application/json",
                    "X-Requested-With": "XMLHttpRequest"
                },
                cache: "no-store"
            });

            if (!response.ok) {
                return;
            }

            const data = await response.json();

            if (data.payment_status === "paid") {
                showPaymentSuccessIntro(data.redirect_url || orderTrackingUrl);
            }
        } catch (error) {
            console.error("Không kiểm tra được trạng thái thanh toán", error);
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        if (currentPaymentStatus === "paid") {
            showPaymentSuccessIntro(orderTrackingUrl);
        } else {
            paymentInterval = setInterval(checkPaymentStatus, 3000);
            checkPaymentStatus();
        }
    });
</script>
@endif
@endsection