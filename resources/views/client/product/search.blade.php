@extends('client.layout.app')

@section('title', 'Tìm kiếm sản phẩm')

@section('content')
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        Tìm kiếm sản phẩm
    </div>

    <div class="card-body">
        <form action="{{ route('product.search') }}" method="GET">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label class="form-label">Từ khóa</label>
                    <input 
                        type="text" 
                        name="keyword" 
                        class="form-control" 
                        placeholder="Nhập tên sản phẩm..."
                        value="{{ request('keyword') }}"
                    >
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Danh mục</label>
                    <select name="cateid" class="form-control">
                        <option value="">Tất cả danh mục</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->cateid }}"
                                {{ request('cateid') == $category->cateid ? 'selected' : '' }}>
                                {{ $category->catename }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Thương hiệu</label>
                    <select name="brandid" class="form-control">
                        <option value="">Tất cả thương hiệu</option>
                        @foreach($brands as $brand)
                            <option value="{{ $brand->id }}"
                                {{ request('brandid') == $brand->id ? 'selected' : '' }}>
                                {{ $brand->brandname }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Sắp xếp</label>
                    <select name="sort" class="form-control">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>
                            Mới nhất
                        </option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>
                            Giá tăng dần
                        </option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>
                            Giá giảm dần
                        </option>
                        <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>
                            Tên A-Z
                        </option>
                        <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>
                            Tên Z-A
                        </option>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Giá từ</label>
                    <input 
                        type="number" 
                        name="price_min" 
                        class="form-control" 
                        value="{{ request('price_min') }}"
                        placeholder="VD: 100000"
                    >
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Giá đến</label>
                    <input 
                        type="number" 
                        name="price_max" 
                        class="form-control" 
                        value="{{ request('price_max') }}"
                        placeholder="VD: 1000000"
                    >
                </div>

                <div class="col-md-3 mb-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">
                        Tìm kiếm
                    </button>

                    <a href="{{ route('product.search') }}" class="btn btn-secondary">
                        Làm mới
                    </a>
                </div>
            </div>
        </form>

        @if($errors->any())
            <div class="alert alert-danger mt-3">
                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header bg-success text-white">
        Kết quả tìm kiếm
    </div>

    <div class="card-body">
        <div class="row">
            @forelse($products as $item)
                <div class="col-md-3 mb-4">
                    <x-client.product :product="$item" />
                </div>
            @empty
                <div class="col-12">
                    <p class="mb-0 text-danger">
                        Không tìm thấy sản phẩm phù hợp.
                    </p>
                </div>
            @endforelse
        </div>

        <div class="mt-3">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection