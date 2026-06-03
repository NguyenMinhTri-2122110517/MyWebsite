@extends('admin.layouts.app')

@section('title', 'Danh sách đơn hàng')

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
            <h2>Quản lý đơn hàng</h2>
            <p>Theo dõi danh sách đơn hàng, trạng thái xử lý và thanh toán</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="modern-card">
        <div class="modern-card-header">
            <div>
                <h5>Danh sách đơn hàng</h5>
                <span>Quản lý thông tin đơn hàng mới nhất trong hệ thống</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th class="text-end">Tổng tiền</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-center">Thanh toán</th>
                        <th class="text-end">Chức năng</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orders as $item)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $item->id }}</span>
                            </td>

                            <td>
                                <strong class="order-code">
                                    {{ $item->order_code }}
                                </strong>
                            </td>

                            <td>
                                <div class="entity-name">
                                    <span class="entity-dot"></span>
                                    <strong>{{ $item->customer?->fullname ?? 'Không có' }}</strong>
                                </div>
                            </td>

                            <td class="text-end">
                                <span class="price-text">
                                    {{ number_format($item->total_amount) }} đ
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="status-badge {{ $orderStatusClass[$item->status] ?? 'status-default' }}">
                                    {{ $orderStatusText[$item->status] ?? $item->status }}
                                </span>
                            </td>

                            <td class="text-center">
                                <span class="status-badge {{ $paymentStatusClass[$item->payment_status] ?? 'status-default' }}">
                                    {{ $paymentStatusText[$item->payment_status] ?? $item->payment_status }}
                                </span>
                            </td>

                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('ad.order.show', $item->id) }}"
                                       class="btn-action btn-detail">
                                        Chi tiết
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-box">
                                    Chưa có đơn hàng nào
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection