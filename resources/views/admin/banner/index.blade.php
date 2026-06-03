@extends('admin.layouts.app')

@section('title', 'Banner')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Quản lý banner</h2>
            <p>Danh sách banner hiển thị trên website</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.banner.trash') }}" class="btn-soft-secondary">
                🗑️ Thùng rác
            </a>

            <a href="{{ route('ad.banner.create') }}" class="btn-soft-primary">
                + Thêm banner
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
                <h5>Danh sách banner</h5>
                <span>Quản lý hình ảnh, vị trí, thứ tự và trạng thái banner</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên banner</th>
                        <th>Hình ảnh</th>
                        <th>Vị trí</th>
                        <th class="text-center">Thứ tự</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end">Chức năng</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($list as $item)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $item->id }}</span>
                            </td>

                            <td>
                                <div class="entity-name">
                                    <span class="entity-dot"></span>
                                    <strong>{{ $item->bannername }}</strong>
                                </div>
                            </td>

                            <td>
                                <img
                                    src="{{ asset('storage/banners/' . $item->thumbnail) }}"
                                    class="admin-thumb banner-thumb"
                                    alt="{{ $item->bannername }}"
                                >
                            </td>

                            <td>
                                <span class="position-badge">
                                    {{ $item->position }}
                                </span>
                            </td>

                            <td class="text-center">
                                <strong>{{ $item->sort_order }}</strong>
                            </td>

                            <td class="text-center">
                                @if($item->status == 1)
                                    <span class="status-badge status-completed">
                                        Hiển thị
                                    </span>
                                @else
                                    <span class="status-badge status-default">
                                        Ẩn
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('ad.banner.edit', ['id' => $item->id]) }}"
                                       class="btn-action btn-edit">
                                        Sửa
                                    </a>

                                    <form action="{{ route('ad.banner.destroy', ['id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa banner này?');">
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
                                    Chưa có banner nào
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