@extends('admin.layouts.app')

@section('title', 'Thùng rác menu')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Thùng rác menu</h2>
            <p>Danh sách menu đã bị xóa mềm</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.menu.index') }}" class="btn-soft-secondary">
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
                <h5>Menu đã xóa</h5>
                <span>Có thể khôi phục hoặc xóa vĩnh viễn menu</span>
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
                        <th>Vị trí</th>
                        <th class="text-center">Sắp xếp</th>
                        <th class="text-center">Ngày xóa</th>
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
                                <span class="position-badge">{{ $menu->position }}</span>
                            </td>

                            <td class="text-center">
                                <span class="quantity-badge">{{ $menu->sort_order }}</span>
                            </td>

                            <td class="text-center">
                                {{ $menu->deleted_at ? $menu->deleted_at->format('d/m/Y H:i') : '' }}
                            </td>

                            <td>
                                <div class="table-actions">
                                    <form action="{{ route('ad.menu.restore', $menu->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-edit">
                                            Khôi phục
                                        </button>
                                    </form>

                                    <form action="{{ route('ad.menu.forceDelete', $menu->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa vĩnh viễn menu này?')">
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
                            <td colspan="8">
                                <div class="empty-box">
                                    Thùng rác menu đang trống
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