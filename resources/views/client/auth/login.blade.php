@extends('client.layout.app')

@section('title', 'Đăng nhập')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="text-center mb-2">Đăng nhập</h3>
                <p class="text-center text-muted mb-4">
                    Đăng nhập để mua hàng và theo dõi đơn hàng.
                </p>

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

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('client.login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email hoặc tên đăng nhập</label>
                        <input 
                            type="text" 
                            name="username" 
                            class="form-control" 
                            value="{{ old('username') }}"
                            placeholder="Nhập email hoặc username"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control"
                            placeholder="Nhập mật khẩu"
                        >
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <label class="small">
                            <input type="checkbox" name="remember">
                            Ghi nhớ đăng nhập
                        </label>

                        <a href="{{ route('client.forgot') }}" class="small text-decoration-none">
                            Quên mật khẩu?
                        </a>
                    </div>

                    <button class="btn btn-dark w-100" type="submit">
                        Đăng nhập
                    </button>
                </form>

                <div class="text-center text-muted my-3">hoặc</div>

                <div class="d-grid gap-2">
                    <a href="{{ route('client.social.redirect', 'google') }}" class="btn btn-outline-danger">
                        Đăng nhập bằng Google
                    </a>

                    <a href="{{ route('client.social.redirect', 'facebook') }}" class="btn btn-outline-primary">
                        Đăng nhập bằng Facebook
                    </a>
                </div>

                <div class="text-center mt-3">
                    Chưa có tài khoản?
                    <a href="{{ route('client.register') }}" class="text-decoration-none">
                        Đăng ký ngay
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection