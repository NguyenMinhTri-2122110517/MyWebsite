@extends('admin.layouts.app')

@section('title', 'Sửa người dùng')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Sửa người dùng</h2>
            <p>Chỉnh sửa thông tin tài khoản: {{ $model->fullname }}</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.user.index') }}" class="btn-soft-secondary">
                ← Quay lại
            </a>
        </div>
    </div>

    <x-admin.panel-error />

    <div class="form-section admin-form">
        <form action="{{ route('ad.user.update', $model->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">Tên đăng nhập</label>
                    <input type="text"
                           name="username"
                           id="username"
                           class="form-control"
                           value="{{ old('username', $model->username) }}">

                    @error('username')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="fullname" class="form-label">Họ tên</label>
                    <input type="text"
                           name="fullname"
                           id="fullname"
                           class="form-control"
                           value="{{ old('fullname', $model->fullname) }}">

                    @error('fullname')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email"
                           name="email"
                           id="email"
                           class="form-control"
                           value="{{ old('email', $model->email) }}">

                    @error('email')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Mật khẩu</label>
                    <input type="password"
                           name="password"
                           id="password"
                           class="form-control"
                           placeholder="Không nhập nếu không muốn đổi mật khẩu">

                    <small class="form-hint">
                        Bỏ trống nếu bạn không muốn thay đổi mật khẩu.
                    </small>

                    @error('password')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3 img-group">
                <label for="thumbnail" class="form-label">Ảnh đại diện</label>
                <input type="file"
                       name="thumbnail"
                       id="thumbnail"
                       class="form-control img-input">

                <div class="img-preview mt-3">
                    @if($model->thumbnail)
                        <img src="{{ asset('storage/users/' . $model->thumbnail) }}"
                             class="admin-thumb-lg"
                             alt="{{ $model->fullname }}">
                    @endif
                </div>

                @error('thumbnail')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Vai trò</label>
                <select name="role" id="role" class="form-select">
                    <option value="0" {{ old('role', $model->role) == 0 ? 'selected' : '' }}>
                        User
                    </option>
                    <option value="1" {{ old('role', $model->role) == 1 ? 'selected' : '' }}>
                        Admin
                    </option>
                </select>

                @error('role')
                    <div class="text-danger mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-soft-warning">
                    Cập nhật người dùng
                </button>

                <a href="{{ route('ad.user.index') }}" class="btn-soft-danger">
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