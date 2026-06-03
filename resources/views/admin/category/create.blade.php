@extends('admin.layouts.app')

@section('title', 'Thêm loại sản phẩm')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Thêm loại sản phẩm</h2>
            <p>Tạo danh mục mới để phân loại sản phẩm</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.cate.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <x-admin.panel-error />

    <div class="form-section admin-form">
        <form action="{{ route('ad.cate.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="catename" class="form-label">Tên loại sản phẩm</label>
                    <input type="text"
                           name="catename"
                           id="catename"
                           class="form-control"
                           value="{{ old('catename') }}"
                           placeholder="Nhập tên loại sản phẩm">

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
                           value="{{ old('slug') }}"
                           placeholder="vd: ao-thun, quan-jean">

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

                <div class="img-preview mt-3"></div>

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
                       {{ old('status', 1) ? 'checked' : '' }}>

                <label class="form-check-label" for="status">
                    Hiển thị loại sản phẩm
                </label>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả loại</label>
                <textarea name="description"
                          id="description"
                          class="form-control"
                          placeholder="Nhập mô tả loại sản phẩm">{{ old('description') }}</textarea>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-soft-success">
                    Lưu loại sản phẩm
                </button>

                <input type="reset" value="Làm lại" class="btn-soft-warning">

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