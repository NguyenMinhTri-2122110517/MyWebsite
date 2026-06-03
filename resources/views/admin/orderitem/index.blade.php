@extends('admin.layouts.app')

@section('title', 'Danh sách chi tiết đơn hàng')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Chi tiết đơn hàng</h2>
            <p>Danh sách sản phẩm nằm trong từng đơn hàng</p>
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
                <h5>Danh sách chi tiết đơn hàng</h5>
                <span>Theo dõi sản phẩm, giá, số lượng và thành tiền của từng đơn hàng</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Đơn hàng</th>
                        <th>Sản phẩm</th>
                        <th class="text-end">Giá</th>
                        <th class="text-center">Số lượng</th>
                        <th class="text-end">Thành tiền</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($orderItems as $item)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $item->id }}</span>
                            </td>

                            <td>
                                <strong class="order-code">
                                    {{ $item->order?->order_code ?? 'Không có' }}
                                </strong>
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
                            <td colspan="6">
                                <div class="empty-box">
                                    Chưa có chi tiết đơn hàng nào
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $orderItems->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection