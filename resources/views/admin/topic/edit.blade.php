@extends('admin.layouts.app')

@section('title', 'Sửa chủ đề')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Sửa chủ đề bài viết</h2>
            <p>Cập nhật thông tin chủ đề: {{ $topic->name }}</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.topic.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <div class="form-section admin-form">
        <form action="{{ route('ad.topic.update', $topic->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Tên chủ đề</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $topic->name) }}">

                @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" class="form-control" value="{{ old('slug', $topic->slug) }}">

                @error('slug')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Mô tả</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $topic->description) }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1" {{ old('status', $topic->status) == 1 ? 'selected' : '' }}>Hiển thị</option>
                    <option value="0" {{ old('status', $topic->status) == 0 ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-soft-primary">
                    Cập nhật
                </button>

                <a href="{{ route('ad.topic.index') }}" class="btn-soft-danger">
                    Hủy
                </a>
            </div>
        </form>
    </div>

</div>
@endsection