@extends('admin.layouts.app')

@section('title', 'Khách hàng')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Quản lý khách hàng</h2>
            <p>Danh sách khách hàng đã đăng ký hoặc đặt hàng trong hệ thống</p>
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
                <h5>Danh sách khách hàng</h5>
                <span>Quản lý thông tin liên hệ và địa chỉ khách hàng</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th>Số điện thoại</th>
                        <th>Địa chỉ</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($customers as $item)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $item->id }}</span>
                            </td>

                            <td>
                                <div class="entity-name">
                                    <span class="entity-dot"></span>
                                    <strong>{{ $item->fullname }}</strong>
                                </div>
                            </td>

                            <td>
                                <span class="customer-email">
                                    {{ $item->email ?? 'Chưa có email' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-phone">
                                    {{ $item->phone ?? 'Chưa có SĐT' }}
                                </span>
                            </td>

                            <td>
                                <span class="customer-address">
                                    {{ $item->address ?? 'Chưa có địa chỉ' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-box">
                                    Chưa có khách hàng nào
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $customers->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection