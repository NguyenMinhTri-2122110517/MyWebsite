@extends('admin.layouts.app')

@section('title', 'Sửa bài viết')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Sửa bài viết</h2>
            <p>Chỉnh sửa thông tin bài viết: {{ $model->title }}</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.post.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <x-admin.panel-error />

    <div class="form-section admin-form">
        <form action="{{ route('ad.post.update', ['id' => $model->id]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="title" class="form-label">Tiêu đề</label>
                <input type="text"
                       name="title"
                       id="title"
                       class="form-control"
                       value="{{ old('title', $model->title) }}">

                @error('title')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="userid" class="form-label">Tác giả</label>
                <select name="userid" id="userid" class="form-select">
                    <option value="">-- Chọn tác giả --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}"
                            {{ old('userid', $model->userid) == $user->id ? 'selected' : '' }}>
                            {{ $user->fullname }}
                        </option>
                    @endforeach
                </select>

                @error('userid')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 img-group">
                <label for="image" class="form-label">Hình ảnh</label>
                <input type="file"
                       name="image"
                       id="image"
                       class="form-control img-input">

                <div class="img-preview mt-3">
                    @if($model->image)
                        <img src="{{ asset('storage/posts/' . $model->image) }}"
                             class="admin-thumb-lg"
                             alt="{{ $model->title }}">
                    @endif
                </div>

                @error('image')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="content" class="form-label">Nội dung</label>
                <textarea name="content"
                          id="content"
                          class="form-control"
                          rows="6">{{ old('content', $model->content) }}</textarea>

                @error('content')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input"
                       type="checkbox"
                       name="status"
                       id="status"
                       value="1"
                       {{ old('status', $model->status) == 1 ? 'checked' : '' }}>

                <label class="form-check-label" for="status">
                    Hiển thị bài viết
                </label>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-soft-warning">
                    Cập nhật bài viết
                </button>

                <a href="{{ route('ad.post.index') }}" class="btn-soft-danger">
                    Hủy
                </a>
            </div>
        </form>
    </div>

</div>
@endsection

@push('vite')
    @vite('resources/js/preview-image.js')
@endpush