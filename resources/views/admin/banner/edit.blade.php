@extends('admin.layouts.app')

@section('title', 'Cập nhật banner')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Cập nhật banner</h2>
            <p>Chỉnh sửa thông tin banner: {{ $model->bannername }}</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.banner.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <x-admin.panel-error />

    <div class="form-section admin-form">
        <form action="{{ route('ad.banner.update', ['id' => $model->id]) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="bannername" class="form-label">Tên banner</label>
                    <input type="text"
                           name="bannername"
                           id="bannername"
                           class="form-control"
                           value="{{ old('bannername', $model->bannername) }}">

                    @error('bannername')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="slug" class="form-label">Slug</label>
                    <input type="text"
                           name="slug"
                           id="slug"
                           class="form-control"
                           value="{{ old('slug', $model->slug) }}">

                    @error('slug')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3 img-group">
                <label for="thumbnail" class="form-label">Hình ảnh</label>
                <input type="file"
                       name="thumbnail"
                       id="thumbnail"
                       class="form-control img-input">

                <div class="img-preview mt-3">
                    @if($model->thumbnail)
                        <img src="{{ asset('storage/banners/' . $model->thumbnail) }}"
                             class="admin-thumb-lg"
                             alt="{{ $model->bannername }}">
                    @endif
                </div>

                @error('thumbnail')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="link" class="form-label">Liên kết</label>
                <input type="text"
                       name="link"
                       id="link"
                       class="form-control"
                       value="{{ old('link', $model->link) }}">

                @error('link')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="position" class="form-label">Vị trí</label>
                    <input type="text"
                           name="position"
                           id="position"
                           class="form-control"
                           value="{{ old('position', $model->position) }}">

                    @error('position')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="sort_order" class="form-label">Thứ tự hiển thị</label>
                    <input type="number"
                           name="sort_order"
                           id="sort_order"
                           class="form-control"
                           value="{{ old('sort_order', $model->sort_order) }}">

                    @error('sort_order')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input"
                       type="checkbox"
                       name="status"
                       value="1"
                       id="status"
                       {{ old('status', $model->status) == 1 ? 'checked' : '' }}>

                <label class="form-check-label" for="status">
                    Hiển thị banner
                </label>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea name="description"
                          id="description"
                          class="form-control">{{ old('description', $model->description) }}</textarea>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-soft-warning">
                    Cập nhật banner
                </button>

                <a href="{{ route('ad.banner.index') }}" class="btn-soft-danger">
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