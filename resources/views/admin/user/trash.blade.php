@extends('admin.layouts.app')

@section('title', 'Thùng rác người dùng')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Thùng rác người dùng</h2>
            <p>Danh sách tài khoản đã bị xóa tạm thời</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.user.index') }}" class="btn-soft-secondary">
                ← Quay lại danh sách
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
                <h5>Người dùng trong thùng rác</h5>
                <span>Có thể khôi phục hoặc xóa vĩnh viễn tài khoản</span>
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
                                    <form action="{{ route('ad.user.restore', ['id' => $item->id]) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-restore">
                                            Khôi phục
                                        </button>
                                    </form>

                                    <form action="{{ route('ad.user.forceDelete', ['id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Xóa vĩnh viễn user này?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-delete">
                                            Xóa vĩnh viễn
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-box">
                                    Không có người dùng nào trong thùng rác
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