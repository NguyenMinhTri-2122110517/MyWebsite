@extends('admin.layouts.app')

@section('title', 'Quản lý chủ đề')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Quản lý chủ đề bài viết</h2>
            <p>Danh sách chủ đề dùng để phân loại bài viết</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.topic.trash') }}" class="btn-soft-secondary">
                🗑️ Thùng rác
            </a>

            <a href="{{ route('ad.topic.create') }}" class="btn-soft-primary">
                + Thêm chủ đề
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
                <h5>Danh sách chủ đề</h5>
                <span>Quản lý tên, slug và trạng thái hiển thị</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên chủ đề</th>
                        <th>Slug</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end">Chức năng</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($topics as $topic)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $topic->id }}</span>
                            </td>

                            <td>
                                <div class="entity-name">
                                    <span class="entity-dot"></span>
                                    <strong>{{ $topic->name }}</strong>
                                </div>
                            </td>

                            <td>
                                <span class="slug-badge">{{ $topic->slug }}</span>
                            </td>

                            <td class="text-center">
                                @if($topic->status == 1)
                                    <span class="status-badge status-completed">Hiển thị</span>
                                @else
                                    <span class="status-badge status-default">Ẩn</span>
                                @endif
                            </td>

                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('ad.topic.edit', $topic->id) }}" class="btn-action btn-edit">
                                        Sửa
                                    </a>

                                    <form action="{{ route('ad.topic.destroy', $topic->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa chủ đề này?')">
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
                                    Chưa có chủ đề nào
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $topics->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection