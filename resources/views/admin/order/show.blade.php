@extends('admin.layouts.app')

@section('title', 'Chi tiết đơn hàng')

@section('content')
@php
    $orderStatusText = [
        'pending' => 'Đang chờ',
        'processing' => 'Đang xử lý',
        'shipping' => 'Đang giao',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
    ];

    $orderStatusClass = [
        'pending' => 'status-pending',
        'processing' => 'status-processing',
        'shipping' => 'status-shipping',
        'completed' => 'status-completed',
        'cancelled' => 'status-cancelled',
    ];

    $paymentStatusText = [
        'unpaid' => 'Chưa thanh toán',
        'paid' => 'Đã thanh toán',
    ];

    $paymentStatusClass = [
        'unpaid' => 'payment-unpaid',
        'paid' => 'payment-paid',
    ];
@endphp

<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Chi tiết đơn hàng</h2>
            <p>Thông tin đơn hàng {{ $order->order_code }}</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.order.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <x-admin.panel-error />

    <div class="row g-4">

        <div class="col-xl-7">
            <div class="modern-card h-100">
                <div class="modern-card-header">
                    <div>
                        <h5>Thông tin đơn hàng</h5>
                        <span>Thông tin khách hàng, địa chỉ và trạng thái hiện tại</span>
                    </div>
                </div>

                <div class="order-info-list">
                    <div class="order-info-item">
                        <span>Mã đơn</span>
                        <strong class="order-code">{{ $order->order_code }}</strong>
                    </div>

                    <div class="order-info-item">
                        <span>Khách hàng</span>
                        <strong>{{ $order->customer?->fullname ?? 'Không có' }}</strong>
                    </div>

                    <div class="order-info-item">
                        <span>Số điện thoại</span>
                        <strong>{{ $order->customer?->phone ?? 'Không có' }}</strong>
                    </div>

                    <div class="order-info-item">
                        <span>Email</span>
                        <strong>{{ $order->customer?->email ?? 'Không có' }}</strong>
                    </div>

                    <div class="order-info-item">
                        <span>Địa chỉ</span>
                        <strong>{{ $order->customer?->address ?? 'Không có' }}</strong>
                    </div>

                    <div class="order-info-item">
                        <span>Ghi chú</span>
                        <strong>{{ $order->note ?? 'Không có' }}</strong>
                    </div>

                    <div class="order-info-item">
                        <span>Tổng tiền</span>
                        <strong class="price-text">
                            {{ number_format($order->total_amount) }} đ
                        </strong>
                    </div>

                    <div class="order-info-item">
                        <span>Trạng thái hiện tại</span>
                        <strong>
                            <span class="status-badge {{ $orderStatusClass[$order->status] ?? 'status-default' }}">
                                {{ $orderStatusText[$order->status] ?? $order->status }}
                            </span>
                        </strong>
                    </div>

                    <div class="order-info-item">
                        <span>Thanh toán hiện tại</span>
                        <strong>
                            <span class="status-badge {{ $paymentStatusClass[$order->payment_status] ?? 'status-default' }}">
                                {{ $paymentStatusText[$order->payment_status] ?? $order->payment_status }}
                            </span>
                        </strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="modern-card h-100">
                <div class="modern-card-header">
                    <div>
                        <h5>Cập nhật trạng thái</h5>
                        <span>Thay đổi trạng thái đơn hàng và thanh toán</span>
                    </div>
                </div>

                <form action="{{ route('ad.order.updateStatus', $order->id) }}"
                      method="POST"
                      class="order-status-form">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="status" class="form-label">Trạng thái đơn hàng</label>
                        <select name="status" id="status" class="form-select">
                            <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>
                                Đang chờ
                            </option>
                            <option value="processing" {{ old('status', $order->status) == 'processing' ? 'selected' : '' }}>
                                Đang xử lý
                            </option>
                            <option value="shipping" {{ old('status', $order->status) == 'shipping' ? 'selected' : '' }}>
                                Đang giao
                            </option>
                            <option value="completed" {{ old('status', $order->status) == 'completed' ? 'selected' : '' }}>
                                Hoàn thành
                            </option>
                            <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>
                                Đã hủy
                            </option>
                        </select>

                        @error('status')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="payment_status" class="form-label">Trạng thái thanh toán</label>
                        <select name="payment_status" id="payment_status" class="form-select">
                            <option value="unpaid" {{ old('payment_status', $order->payment_status) == 'unpaid' ? 'selected' : '' }}>
                                Chưa thanh toán
                            </option>
                            <option value="paid" {{ old('payment_status', $order->payment_status) == 'paid' ? 'selected' : '' }}>
                                Đã thanh toán
                            </option>
                        </select>

                        @error('payment_status')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit"
                            class="btn-soft-warning w-100"
                            onclick="return confirm('Bạn có chắc muốn cập nhật trạng thái đơn hàng này?')">
                        Cập nhật trạng thái
                    </button>
                </form>
            </div>
        </div>

    </div>

    <div class="modern-card mt-4">
        <div class="modern-card-header">
            <div>
                <h5>Danh sách sản phẩm</h5>
                <span>Các sản phẩm thuộc đơn hàng này</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Sản phẩm</th>
                        <th class="text-end">Giá</th>
                        <th class="text-center">Số lượng</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($order->items as $item)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $loop->iteration }}</span>
                            </td>

                            <td>
                                <div class="entity-name">
                                    <span class="entity-dot"></span>
                                    <strong>{{ $item->product?->proname ?? 'Sản phẩm đã bị xóa' }}</strong>
                                </div>
                            </td>

                            <td class="text-end">
                                {{ number_format($item->price) }} đ
                            </td>

                            <td class="text-center">
                                <span class="quantity-badge">
                                    {{ $item->quantity }}
                                </span>
                            </td>

                            <td class="text-end">
                                <span class="price-text">
                                    {{ number_format($item->price * $item->quantity) }} đ
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-box">
                                    Chưa có sản phẩm trong đơn hàng
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection