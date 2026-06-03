@extends('client.layout.app')

@section('title', 'Quên mật khẩu')

@section('content')
<div class="row justify-content-center my-5">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <h3 class="text-center mb-2">Quên mật khẩu</h3>
                <p class="text-center text-muted mb-4">
                    Nhập email để nhận mật khẩu mới.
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

                <form action="{{ route('client.forgot.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control" 
                            value="{{ old('email') }}"
                            placeholder="Nhập email của bạn"
                        >
                    </div>

                    <button class="btn btn-dark w-100" type="submit">
                        Gửi mật khẩu mới
                    </button>
                </form>

                <div class="text-center mt-3">
                    <a href="{{ route('client.login') }}" class="text-decoration-none">
                        Quay lại đăng nhập
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection