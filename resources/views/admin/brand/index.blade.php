@extends('admin.layouts.app')

@section('title', 'Thương hiệu')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Quản lý thương hiệu</h2>
            <p>Danh sách thương hiệu đang có trong hệ thống</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.brand.trash') }}" class="btn-soft-secondary">
                🗑️ Thùng rác
            </a>

            <a href="{{ route('ad.brand.create') }}" class="btn-soft-primary">
                + Thêm thương hiệu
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
                <h5>Danh sách thương hiệu</h5>
                <span>Quản lý hình ảnh và trạng thái hiển thị</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên thương hiệu</th>
                        <th>Hình ảnh</th>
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
                                    <strong>{{ $item->brandname }}</strong>
                                </div>
                            </td>

                            <td>
                                <img src="{{ asset('storage/brands/' . $item->thumbnail) }}"
                                     class="admin-thumb"
                                     alt="{{ $item->brandname }}">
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
                                    <a href="{{ route('ad.brand.edit', ['id' => $item->id]) }}"
                                       class="btn-action btn-edit">
                                        Sửa
                                    </a>

                                    <form action="{{ route('ad.brand.destroy', ['id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa thương hiệu này?');">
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
                            <td colspan="5">
                                <div class="empty-box">
                                    Chưa có thương hiệu nào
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