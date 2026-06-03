@extends('admin.layouts.app')

@section('title', 'Cập nhật loại sản phẩm')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Cập nhật loại sản phẩm</h2>
            <p>Chỉnh sửa thông tin danh mục: {{ $model->catename }}</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.cate.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <x-admin.panel-error />

    <div class="form-section admin-form">
        <form action="{{ route('ad.cate.update', ['id' => $model->cateid]) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="catename" class="form-label">Tên loại sản phẩm</label>
                    <input type="text"
                           name="catename"
                           id="catename"
                           class="form-control"
                           value="{{ old('catename', $model->catename) }}">

                    @error('catename')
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
                        <img src="{{ asset('storage/categories/' . $model->thumbnail) }}"
                             class="admin-thumb-lg"
                             alt="{{ $model->catename }}">
                    @endif
                </div>

                @error('thumbnail')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input"
                       type="checkbox"
                       name="status"
                       value="1"
                       id="status"
                       {{ old('status', $model->status) == 1 ? 'checked' : '' }}>

                <label class="form-check-label" for="status">
                    Hiển thị loại sản phẩm
                </label>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả loại</label>
                <textarea name="description"
                          id="description"
                          class="form-control">{{ old('description', $model->description) }}</textarea>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-soft-warning">
                    Cập nhật loại sản phẩm
                </button>

                <a href="{{ route('ad.cate.index') }}" class="btn-soft-danger">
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