@extends('admin.layouts.app')

@section('title', 'Thêm sản phẩm')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Thêm sản phẩm</h2>
            <p>Tạo sản phẩm mới với giá, danh mục, thương hiệu và hình ảnh</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.product.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <x-admin.panel-error />

    <div class="form-section admin-form product-form">
        <form action="{{ route('ad.product.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="proname" class="form-label">Tên sản phẩm</label>
                    <input type="text"
                           name="proname"
                           id="proname"
                           class="form-control"
                           value="{{ old('proname') }}"
                           placeholder="Nhập tên sản phẩm">

                    @error('proname')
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
                           placeholder="vd: ao-thun-nam">

                    @error('slug')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="price" class="form-label">Giá gốc</label>
                    <input type="number"
                           name="price"
                           id="price"
                           class="form-control"
                           value="{{ old('price') }}"
                           placeholder="Nhập giá gốc">

                    @error('price')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="discount_price" class="form-label">Giá giảm</label>
                    <input type="number"
                           name="discount_price"
                           id="discount_price"
                           class="form-control"
                           value="{{ old('discount_price') }}"
                           placeholder="Nhập giá giảm nếu có">

                    @error('discount_price')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="cateid" class="form-label">Danh mục</label>
                    <select name="cateid" id="cateid" class="form-select">
                        <option value="">-- Chọn danh mục --</option>
                        @foreach($categories as $row)
                            <option value="{{ $row->cateid }}" {{ old('cateid') == $row->cateid ? 'selected' : '' }}>
                                {{ $row->catename }}
                            </option>
                        @endforeach
                    </select>

                    @error('cateid')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="brandid" class="form-label">Thương hiệu</label>
                    <select name="brandid" id="brandid" class="form-select">
                        <option value="">-- Chọn thương hiệu --</option>
                        @foreach($brands as $row)
                            <option value="{{ $row->id }}" {{ old('brandid') == $row->id ? 'selected' : '' }}>
                                {{ $row->brandname }}
                            </option>
                        @endforeach
                    </select>

                    @error('brandid')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input"
                       type="checkbox"
                       name="status"
                       id="status"
                       value="1"
                       {{ old('status', 1) ? 'checked' : '' }}>

                <label class="form-check-label" for="status">
                    Hiển thị sản phẩm
                </label>
            </div>

            <div class="mb-3 img-group">
                <label for="thumbnail" class="form-label">Hình ảnh đại diện</label>
                <input type="file"
                       name="thumbnail"
                       id="thumbnail"
                       class="form-control img-input">

                <div class="img-preview mt-3"></div>

                @error('thumbnail')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 img-group">
                <label for="images" class="form-label">Hình ảnh liên quan</label>
                <input type="file"
                       name="images[]"
                       id="images"
                       class="form-control img-input"
                       multiple>

                <div class="img-preview mt-3"></div>

                @error('images.*')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Mô tả</label>
                <textarea name="description"
                          id="description"
                          class="form-control"
                          rows="5"
                          placeholder="Nhập mô tả sản phẩm">{{ old('description') }}</textarea>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-soft-success">
                    Lưu sản phẩm
                </button>

                <input type="reset" value="Làm lại" class="btn-soft-warning">

                <a href="{{ route('ad.product.index') }}" class="btn-soft-danger">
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