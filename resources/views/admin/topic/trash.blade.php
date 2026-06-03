@extends('admin.layouts.app')

@section('title', 'Thùng rác chủ đề')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Thùng rác chủ đề bài viết</h2>
            <p>Danh sách chủ đề đã bị xóa mềm</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.topic.index') }}" class="btn-soft-secondary">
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
                <h5>Chủ đề đã xóa</h5>
                <span>Có thể khôi phục hoặc xóa vĩnh viễn chủ đề</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên chủ đề</th>
                        <th>Slug</th>
                        <th class="text-center">Ngày xóa</th>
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
                                {{ $topic->deleted_at ? $topic->deleted_at->format('d/m/Y H:i') : '' }}
                            </td>

                            <td>
                                <div class="table-actions">
                                    <form action="{{ route('ad.topic.restore', $topic->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-edit">
                                            Khôi phục
                                        </button>
                                    </form>

                                    <form action="{{ route('ad.topic.forceDelete', $topic->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa vĩnh viễn chủ đề này?')">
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
                            <td colspan="5">
                                <div class="empty-box">
                                    Thùng rác chủ đề đang trống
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