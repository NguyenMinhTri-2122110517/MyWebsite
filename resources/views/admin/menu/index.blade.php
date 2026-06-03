@extends('admin.layouts.app')

@section('title', 'Quản lý menu')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Quản lý menu</h2>
            <p>Danh sách menu đang hiển thị trên website</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.menu.trash') }}" class="btn-soft-secondary">
                🗑️ Thùng rác
            </a>

            <a href="{{ route('ad.menu.create') }}" class="btn-soft-primary">
                + Thêm menu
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
                <h5>Danh sách menu</h5>
                <span>Quản lý đường dẫn, vị trí và trạng thái menu</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên menu</th>
                        <th>Link</th>
                        <th>Loại</th>
                        <th>Menu cha</th>
                        <th>Vị trí</th>
                        <th class="text-center">Sắp xếp</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end">Chức năng</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($menus as $menu)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $menu->id }}</span>
                            </td>

                            <td>
                                <div class="entity-name">
                                    <span class="entity-dot"></span>
                                    <strong>{{ $menu->name }}</strong>
                                </div>
                            </td>

                            <td>
                                <span class="slug-badge">{{ $menu->link }}</span>
                            </td>

                            <td>
                                <span class="position-badge">{{ $menu->type }}</span>
                            </td>

                            <td>
                                {{ $menu->parent->name ?? 'Không có' }}
                            </td>

                            <td>
                                <span class="position-badge">{{ $menu->position }}</span>
                            </td>

                            <td class="text-center">
                                <span class="quantity-badge">{{ $menu->sort_order }}</span>
                            </td>

                            <td class="text-center">
                                @if($menu->status == 1)
                                    <span class="status-badge status-completed">Hiển thị</span>
                                @else
                                    <span class="status-badge status-default">Ẩn</span>
                                @endif
                            </td>

                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('ad.menu.edit', $menu->id) }}" class="btn-action btn-edit">
                                        Sửa
                                    </a>

                                    <form action="{{ route('ad.menu.destroy', $menu->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa menu này?')">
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
                            <td colspan="9">
                                <div class="empty-box">
                                    Chưa có menu nào
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $menus->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection