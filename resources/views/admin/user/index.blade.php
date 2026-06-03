@extends('admin.layouts.app')

@section('title', 'Người dùng')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Quản lý người dùng</h2>
            <p>Danh sách tài khoản người dùng và quản trị viên trong hệ thống</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.user.trash') }}" class="btn-soft-secondary">
                🗑️ Thùng rác
            </a>

            <a href="{{ route('ad.user.create') }}" class="btn-soft-primary">
                + Thêm người dùng
            </a>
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
                <h5>Danh sách người dùng</h5>
                <span>Quản lý thông tin đăng nhập, email, ảnh đại diện và quyền hạn</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Ảnh</th>
                        <th>Username</th>
                        <th>Họ tên</th>
                        <th>Email</th>
                        <th class="text-center">Role</th>
                        <th class="text-end">Chức năng</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($list as $item)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $item->id }}</span>
                            </td>

                            <td>
                                @if($item->thumbnail)
                                    <img src="{{ asset('storage/users/' . $item->thumbnail) }}"
                                         class="user-avatar-img"
                                         alt="{{ $item->fullname }}">
                                @else
                                    <div class="user-avatar-fallback">
                                        {{ strtoupper(substr($item->fullname ?? $item->username ?? 'U', 0, 1)) }}
                                    </div>
                                @endif
                            </td>

                            <td>
                                <strong class="username-text">
                                    {{ $item->username }}
                                </strong>
                            </td>

                            <td>
                                <div class="entity-name">
                                    <span class="entity-dot"></span>
                                    <strong>{{ $item->fullname }}</strong>
                                </div>
                            </td>

                            <td>
                                <span class="customer-email">
                                    {{ $item->email }}
                                </span>
                            </td>

                            <td class="text-center">
                                @if ($item->role == 1)
                                    <span class="role-badge role-admin">Admin</span>
                                @else
                                    <span class="role-badge role-user">User</span>
                                @endif
                            </td>

                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('ad.user.edit', ['id' => $item->id]) }}"
                                       class="btn-action btn-edit">
                                        Sửa
                                    </a>

                                    <form action="{{ route('ad.user.destroy', ['id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa user này?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-delete">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-box">
                                    Chưa có người dùng nào
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $list->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection