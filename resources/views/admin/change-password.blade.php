@extends('admin.layouts.app')

@section('title', 'Đổi mật khẩu')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Đổi mật khẩu</h2>
            <p>Cập nhật mật khẩu tài khoản quản trị để bảo mật hệ thống</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="security-card">
        <div class="security-card-left">
            <div class="security-icon">
                🔐
            </div>

            <h4>Bảo mật tài khoản</h4>
            <p>
                Hãy sử dụng mật khẩu mạnh, bao gồm chữ hoa, chữ thường,
                số và ký tự đặc biệt để tăng độ an toàn.
            </p>
        </div>

        <div class="security-card-right">
            <form action="{{ route('ad.change-password.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="current_password" class="form-label">
                        Mật khẩu hiện tại
                    </label>

                    <input type="password"
                           name="current_password"
                           id="current_password"
                           class="form-control"
                           placeholder="Nhập mật khẩu hiện tại">

                    @error('current_password')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password" class="form-label">
                        Mật khẩu mới
                    </label>

                    <input type="password"
                           name="new_password"
                           id="new_password"
                           class="form-control"
                           placeholder="Nhập mật khẩu mới">

                    @error('new_password')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="new_password_confirmation" class="form-label">
                        Nhập lại mật khẩu mới
                    </label>

                    <input type="password"
                           name="new_password_confirmation"
                           id="new_password_confirmation"
                           class="form-control"
                           placeholder="Nhập lại mật khẩu mới">
                </div>

                <div class="form-footer">
                    <button type="submit" class="btn-soft-warning">
                        Cập nhật mật khẩu
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection