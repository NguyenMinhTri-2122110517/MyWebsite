@extends('admin.layouts.app')

@section('content')
<div class="dashboard-page">

    <div class="dashboard-hero">
        <div>
            <h2>Tổng quan hệ thống</h2>
            <p>Theo dõi nhanh sản phẩm, đơn hàng, khách hàng và hoạt động mới nhất.</p>
        </div>

        <div class="dashboard-date">
            <span>Hôm nay</span>
            <strong id="currentDateTime"></strong>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="stat-card stat-product">
                <div class="stat-icon">🛍️</div>
                <div>
                    <p>Sản phẩm</p>
                    <h3>{{ $totalProducts }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="stat-card stat-order">
                <div class="stat-icon">📦</div>
                <div>
                    <p>Đơn hàng</p>
                    <h3>{{ $totalOrders }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="stat-card stat-customer">
                <div class="stat-icon">🤝</div>
                <div>
                    <p>Khách hàng</p>
                    <h3>{{ $totalCustomers }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="stat-card stat-category">
                <div class="stat-icon">📂</div>
                <div>
                    <p>Danh mục</p>
                    <h3>{{ $totalCategories }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="stat-card stat-brand">
                <div class="stat-icon">🏷️</div>
                <div>
                    <p>Thương hiệu</p>
                    <h3>{{ $totalBrands }}</h3>
                </div>
            </div>
        </div>

        <div class="col-xl-2 col-md-4 col-sm-6">
            <div class="stat-card stat-user">
                <div class="stat-icon">👤</div>
                <div>
                    <p>Người dùng</p>
                    <h3>{{ $totalUsers }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mt-2">
        <div class="col-xl-6">
            <div class="modern-card">
                <div class="modern-card-header">
                    <div>
                        <h5>5 sản phẩm mới nhất</h5>
                        <span>Danh sách sản phẩm vừa được thêm</span>
                    </div>
                    <a href="{{ route('ad.product.index') }}" class="view-all-link">Xem tất cả</a>
                </div>

                <div class="table-responsive">
                    <table class="table modern-table align-middle">
                        <thead>
                            <tr>
                                <th>Tên sản phẩm</th>
                                <th>Danh mục</th>
                                <th>Thương hiệu</th>
                                <th class="text-end">Giá</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($latestProducts as $product)
                            <tr>
                                <td>
                                    <div class="product-name">
                                        <span class="product-dot"></span>
                                        <strong>{{ $product->proname }}</strong>
                                    </div>
                                </td>
                                <td>{{ $product->category->catename ?? 'Không có' }}</td>
                                <td>{{ $product->brand->brandname ?? 'Không có' }}</td>
                                <td class="text-end price-text">
                                    {{ number_format($product->price) }} đ
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-box">
                                        Chưa có sản phẩm
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="modern-card">
                <div class="modern-card-header">
                    <div>
                        <h5>5 đơn hàng mới nhất</h5>
                        <span>Các đơn hàng vừa được tạo gần đây</span>
                    </div>
                    <a href="{{ route('ad.order.index') }}" class="view-all-link">Xem tất cả</a>
                </div>

                <div class="table-responsive">
                    <table class="table modern-table align-middle">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách hàng</th>
                                <th class="text-end">Tổng tiền</th>
                                <th class="text-center">Trạng thái</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($latestOrders as $order)
                            <tr>
                                <td>
                                    <strong class="order-code">
                                        {{ $order->order_code }}
                                    </strong>
                                </td>
                                <td>{{ $order->customer->fullname ?? 'Không có' }}</td>
                                <td class="text-end price-text">
                                    {{ number_format($order->total_amount) }} đ
                                </td>
                                <td class="text-center">
                                    @php
                                    $statusText = strtolower($order->status);
                                    @endphp

                                    @if($statusText == 'pending' || $statusText == 'chờ xử lý')
                                    <span class="status-badge status-pending">Chờ xử lý</span>
                                    @elseif($statusText == 'processing' || $statusText == 'đang xử lý')
                                    <span class="status-badge status-processing">Đang xử lý</span>
                                    @elseif($statusText == 'shipping' || $statusText == 'đang giao')
                                    <span class="status-badge status-shipping">Đang giao</span>
                                    @elseif($statusText == 'completed' || $statusText == 'hoàn thành')
                                    <span class="status-badge status-completed">Hoàn thành</span>
                                    @elseif($statusText == 'cancelled' || $statusText == 'đã hủy')
                                    <span class="status-badge status-cancelled">Đã hủy</span>
                                    @else
                                    <span class="status-badge status-default">
                                        {{ $order->status }}
                                    </span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4">
                                    <div class="empty-box">
                                        Chưa có đơn hàng
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    function updateDateTime() {
        const now = new Date();

        const day = String(now.getDate()).padStart(2, '0');
        const month = String(now.getMonth() + 1).padStart(2, '0');
        const year = now.getFullYear();

        const hours = String(now.getHours()).padStart(2, '0');
        const minutes = String(now.getMinutes()).padStart(2, '0');
        const seconds = String(now.getSeconds()).padStart(2, '0');

        document.getElementById('currentDateTime').innerText =
            `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
    }

    updateDateTime();
    setInterval(updateDateTime, 1000);
</script>
@endsection