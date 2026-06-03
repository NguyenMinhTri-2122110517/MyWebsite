@extends('admin.layouts.app')

@section('title', 'Thêm chủ đề')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Thêm chủ đề bài viết</h2>
            <p>Tạo chủ đề mới để phân loại bài viết</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.topic.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <div class="form-section admin-form">
        <form action="{{ route('ad.topic.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tên chủ đề</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nhập tên chủ đề">

                @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ old('slug') }}" placeholder="chu-de-bai-viet">

                @error('slug')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="4" placeholder="Nhập mô tả">{{ old('description') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Hiển thị</option>
                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-soft-primary">
                    Lưu chủ đề
                </button>

                <a href="{{ route('ad.topic.index') }}" class="btn-soft-danger">
                    Hủy
                </a>
            </div>
        </form>
    </div>

</div>
@endsection