@extends('client.layout.app')

@section('title', 'Đăng ký')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="text-center mb-2">Đăng ký</h3>
                <p class="text-center text-muted mb-4">
                    Tạo tài khoản để mua hàng nhanh hơn.
                </p>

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

                <form action="{{ route('client.register.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Họ tên</label>
                        <input 
                            type="text" 
                            name="fullname" 
                            class="form-control" 
                            value="{{ old('fullname') }}"
                            placeholder="Nhập họ tên"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Tên đăng nhập</label>
                        <input 
                            type="text" 
                            name="username" 
                            class="form-control" 
                            value="{{ old('username') }}"
                            placeholder="Nhập username"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control" 
                            value="{{ old('email') }}"
                            placeholder="Nhập email"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Mật khẩu</label>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control"
                            placeholder="Mật khẩu gồm chữ và số"
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Xác nhận mật khẩu</label>
                        <input 
                            type="password" 
                            name="password_confirmation" 
                            class="form-control"
                            placeholder="Nhập lại mật khẩu"
                        >
                    </div>

                    <button class="btn btn-dark w-100" type="submit">
                        Đăng ký
                    </button>
                </form>

                <div class="text-center text-muted my-3">hoặc</div>

                <div class="d-grid gap-2">
                    <a href="{{ route('client.social.redirect', 'google') }}" class="btn btn-outline-danger">
                        Đăng ký bằng Google
                    </a>

                    <a href="{{ route('client.social.redirect', 'facebook') }}" class="btn btn-outline-primary">
                        Đăng ký bằng Facebook
                    </a>
                </div>

                <div class="text-center mt-3">
                    Đã có tài khoản?
                    <a href="{{ route('client.login') }}" class="text-decoration-none">
                        Đăng nhập
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection