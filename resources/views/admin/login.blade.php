<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập hệ thống</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="admin-login-page">

        <div class="admin-login-left">
            <img src="{{ asset('images/anh-dai-dien.jpg') }}" alt="Login Image">

            <div class="admin-login-overlay">
                <h1>Bella Moda</h1>
                <p>Quản trị hệ thống bán hàng thời trang</p>
            </div>
        </div>

        <div class="admin-login-right">
            <div class="admin-login-box">

                <div class="admin-login-logo">
                    <img src="{{ asset('images/anh-dai-dien.jpg') }}" alt="Logo">
                </div>

                <div class="admin-login-title">
                    <h3>Đăng nhập hệ thống</h3>
                    <p>Chào mừng bạn quay lại trang quản trị.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('ad.login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="username" class="form-label">
                            Tên đăng nhập
                        </label>

                        <input type="text"
                               class="form-control"
                               id="username"
                               name="username"
                               value="{{ old('username') }}"
                               placeholder="Nhập tên đăng nhập">

                        @error('username')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            Mật khẩu
                        </label>

                        <input type="password"
                               class="form-control"
                               id="password"
                               name="password"
                               placeholder="Nhập mật khẩu">

                        @error('password')
                            <div class="text-danger mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="admin-login-options">
                        <label>
                            <input type="checkbox" name="remember">
                            <span>Ghi nhớ đăng nhập</span>
                        </label>

                        <a href="{{ route('ad.forgot') }}">
                            Quên mật khẩu?
                        </a>
                    </div>

                    <button type="submit" class="admin-login-button">
                        Đăng nhập
                    </button>
                </form>

            </div>
        </div>

    </div>
</body>
</html>