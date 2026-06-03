<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="auth-page">
        <div class="auth-card forgot-card">

            <div class="auth-logo">
                A
            </div>

            <div class="auth-header">
                <h3>Quên mật khẩu</h3>
                <p>Nhập email tài khoản để nhận hướng dẫn khôi phục mật khẩu.</p>
            </div>

            <x-admin.panel-error />

            <form action="{{ route('ad.forgot.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">
                        Email
                    </label>

                    <input type="text"
                           class="form-control"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="Nhập email của bạn">

                    @error('email')
                        <div class="text-danger mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="auth-submit-btn">
                    Gửi email khôi phục
                </button>

                <div class="auth-back-link">
                    <a href="{{ route('ad.login') }}">
                        ← Quay lại đăng nhập
                    </a>
                </div>
            </form>

        </div>
    </div>
</body>
</html>