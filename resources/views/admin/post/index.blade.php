@extends('admin.layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Quản lý bài viết</h2>
            <p>Danh sách bài viết hiển thị trên website</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.post.trash') }}" class="btn-soft-secondary">
                🗑️ Thùng rác
            </a>

            <a href="{{ route('ad.post.create') }}" class="btn-soft-primary">
                + Thêm bài viết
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
                <h5>Danh sách bài viết</h5>
                <span>Quản lý tiêu đề, tác giả, hình ảnh và trạng thái bài viết</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tiêu đề</th>
                        <th>Slug</th>
                        <th>Tác giả</th>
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
                                    <strong>{{ $item->title }}</strong>
                                </div>
                            </td>

                            <td>
                                <span class="slug-badge">
                                    {{ $item->slug }}
                                </span>
                            </td>

                            <td>
                                {{ $item->user ? $item->user->fullname : 'Không có' }}
                            </td>

                            <td>
                                <img src="{{ asset('storage/posts/' . $item->image) }}"
                                     class="admin-thumb"
                                     alt="{{ $item->title }}">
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
                                    <a href="{{ route('ad.post.edit', ['id' => $item->id]) }}"
                                       class="btn-action btn-edit">
                                        Sửa
                                    </a>

                                    <form action="{{ route('ad.post.delete', ['id' => $item->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa bài viết này?')">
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
                                    Chưa có bài viết nào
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