@extends('admin.layouts.app')

@section('title', 'Thêm banner')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Thêm banner</h2>
            <p>Tạo banner mới để hiển thị trên website</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.banner.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <x-admin.panel-error />

    <div class="form-section admin-form">
        <form action="{{ route('ad.banner.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="bannername" class="form-label">Tên banner</label>
                    <input type="text"
                           name="bannername"
                           id="bannername"
                           class="form-control"
                           value="{{ old('bannername') }}"
                           placeholder="Nhập tên banner">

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
                           value="{{ old('slug') }}"
                           placeholder="vd: banner-trang-chu">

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

            <div class="mb-3">
                <label for="link" class="form-label">Liên kết</label>
                <input type="text"
                       name="link"
                       id="link"
                       class="form-control"
                       value="{{ old('link') }}"
                       placeholder="/san-pham">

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
                           value="{{ old('position', 'home') }}"
                           placeholder="home">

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
                           value="{{ old('sort_order', 1) }}">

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
                       {{ old('status', 1) ? 'checked' : '' }}>

                <label class="form-check-label" for="status">
                    Hiển thị banner
                </label>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea name="description"
                          id="description"
                          class="form-control"
                          placeholder="Nhập mô tả banner">{{ old('description') }}</textarea>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-soft-success">
                    Lưu banner
                </button>

                <input type="reset" value="Làm lại" class="btn-soft-warning">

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