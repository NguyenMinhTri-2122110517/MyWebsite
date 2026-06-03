@extends('admin.layouts.app')

@section('title', 'Thêm menu')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Thêm menu</h2>
            <p>Tạo menu mới cho website</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.menu.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <div class="form-section admin-form">
        <form action="{{ route('ad.menu.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Tên menu</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" placeholder="Nhập tên menu">

                @error('name')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Link</label>
                <input type="text" name="link" class="form-control" value="{{ old('link') }}" placeholder="/bai-viet">
            </div>

            <div class="mb-3">
                <label class="form-label">Loại menu</label>
                <select name="type" class="form-select">
                    <option value="custom" {{ old('type') == 'custom' ? 'selected' : '' }}>Custom</option>
                    <option value="category" {{ old('type') == 'category' ? 'selected' : '' }}>Category</option>
                    <option value="brand" {{ old('type') == 'brand' ? 'selected' : '' }}>Brand</option>
                    <option value="topic" {{ old('type') == 'topic' ? 'selected' : '' }}>Topic</option>
                    <option value="page" {{ old('type') == 'page' ? 'selected' : '' }}>Page</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Menu cha</label>
                <select name="parent_id" class="form-select">
                    <option value="">Không có</option>
                    @foreach($parents as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Vị trí</label>
                    <select name="position" class="form-select">
                        <option value="mainmenu" {{ old('position') == 'mainmenu' ? 'selected' : '' }}>Main menu</option>
                        <option value="footermenu" {{ old('position') == 'footermenu' ? 'selected' : '' }}>Footer menu</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Thứ tự sắp xếp</label>
                    <input type="number" name="sort_order" class="form-control" value="{{ old('sort_order', 1) }}">
                </div>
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
                    Lưu menu
                </button>

                <a href="{{ route('ad.menu.index') }}" class="btn-soft-danger">
                    Hủy
                </a>
            </div>
        </form>
    </div>

</div>
@endsection