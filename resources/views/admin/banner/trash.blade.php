@extends('admin.layouts.app')

@section('title', 'Thùng rác banner')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Thùng rác banner</h2>
            <p>Danh sách banner đã bị xóa tạm thời</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.banner.index') }}" class="btn-soft-secondary">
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
                <h5>Banner trong thùng rác</h5>
                <span>Có thể khôi phục hoặc xóa vĩnh viễn banner</span>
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
                                <img src="{{ asset('storage/banners/' . $item->thumbnail) }}"
                                     class="admin-thumb"
                                     alt="{{ $item->bannername }}">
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
                                    <form action="{{ route('ad.banner.restore', ['id' => $item->id]) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-restore">
                                            Khôi phục
                                        </button>
                                    </form>

                                    <form action="{{ route('ad.banner.forceDelete', ['id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Xóa vĩnh viễn banner này?');">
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
                                    Không có banner nào trong thùng rác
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