@extends('admin.layouts.app')

@section('title', 'Danh sách sản phẩm')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Quản lý sản phẩm</h2>
            <p>Danh sách sản phẩm, giá bán, danh mục, thương hiệu và trạng thái</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.product.trash') }}" class="btn-soft-secondary">
                🗑️ Thùng rác
            </a>

            <a href="{{ route('ad.product.create') }}" class="btn-soft-primary">
                + Thêm sản phẩm
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="modern-card mb-4">
        <div class="modern-card-header">
            <div>
                <h5>Bộ lọc sản phẩm</h5>
                <span>Tìm kiếm theo tên, khoảng giá và sắp xếp sản phẩm</span>
            </div>
        </div>

        <form method="GET" class="row g-3">
            <div class="col-xl-3 col-md-6">
                <input type="text"
                       name="keyword"
                       class="form-control"
                       placeholder="Tìm tên sản phẩm"
                       value="{{ $keyword }}">
            </div>

            <div class="col-xl-2 col-md-6">
                <input type="number"
                       name="price_min"
                       class="form-control"
                       placeholder="Giá từ"
                       value="{{ $price_min }}">
            </div>

            <div class="col-xl-2 col-md-6">
                <input type="number"
                       name="price_max"
                       class="form-control"
                       placeholder="Đến giá"
                       value="{{ $price_max }}">
            </div>

            <div class="col-xl-3 col-md-6">
                <select name="sort" class="form-select">
                    <option value="">-- Sắp xếp --</option>
                    <option value="name_asc" {{ $sort == 'name_asc' ? 'selected' : '' }}>Tên từ A-Z</option>
                    <option value="name_desc" {{ $sort == 'name_desc' ? 'selected' : '' }}>Tên từ Z-A</option>
                    <option value="price_asc" {{ $sort == 'price_asc' ? 'selected' : '' }}>Giá tăng dần</option>
                    <option value="price_desc" {{ $sort == 'price_desc' ? 'selected' : '' }}>Giá giảm dần</option>
                </select>
            </div>

            <div class="col-xl-2 col-md-12">
                <button class="btn-soft-primary filter-btn">
                    Tìm kiếm
                </button>
            </div>
        </form>
    </div>

    <div class="modern-card">
        <div class="modern-card-header">
            <div>
                <h5>Danh sách sản phẩm</h5>
                <span>Quản lý thông tin hiển thị của sản phẩm</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên sản phẩm</th>
                        <th>Ảnh</th>
                        <th class="text-end">Giá gốc</th>
                        <th class="text-center">Giảm giá</th>
                        <th class="text-end">Giá bán</th>
                        <th>Loại SP</th>
                        <th>Thương hiệu</th>
                        <th class="text-center">Trạng thái</th>
                        <th class="text-end">Chức năng</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $product)
                        <tr>
                            <td>
                                <span class="id-badge">#{{ $product->id }}</span>
                            </td>

                            <td>
                                <div class="entity-name">
                                    <span class="entity-dot"></span>
                                    <strong>{{ $product->proname }}</strong>
                                </div>
                            </td>

                            <td>
                                <img src="{{ asset('storage/products/' . $product->image) }}"
                                     class="admin-thumb"
                                     alt="{{ $product->proname }}">
                            </td>

                            <td class="text-end">
                                {{ number_format($product->price) }} đ
                            </td>

                            <td class="text-center">
                                @if($product->discount_percent > 0)
                                    <span class="discount-badge">
                                        -{{ $product->discount_percent }}%
                                    </span>
                                @else
                                    <span class="text-muted">Không</span>
                                @endif
                            </td>

                            <td class="text-end">
                                <span class="price-text">
                                    {{ number_format($product->final_price) }} đ
                                </span>
                            </td>

                            <td>
                                {{ $product->category ? $product->category->catename : 'Không có' }}
                            </td>

                            <td>
                                {{ $product->brand ? $product->brand->brandname : 'Không có' }}
                            </td>

                            <td class="text-center">
                                @if($product->status == 1)
                                    <span class="status-badge status-completed">
                                        Hiển thị
                                    </span>
                                @else
                                    <span class="status-badge status-default">
                                        Ẩn
                                    </span>
                                @endif
                            </td>

                            <td>
                                <div class="table-actions">
                                    <a href="{{ route('ad.product.edit', ['id' => $product->id]) }}"
                                       class="btn-action btn-edit">
                                        Sửa
                                    </a>

                                    <form action="{{ route('ad.product.delete', ['id' => $product->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-delete">
                                            Xóa
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10">
                                <div class="empty-box">
                                    Chưa có sản phẩm nào
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="product-bottom-bar">
            <form method="GET">
                <input type="hidden" name="keyword" value="{{ $keyword }}">
                <input type="hidden" name="price_min" value="{{ $price_min }}">
                <input type="hidden" name="price_max" value="{{ $price_max }}">
                <input type="hidden" name="sort" value="{{ $sort }}">

                <select name="limit" class="form-select product-limit-select" onchange="this.form.submit()">
                    <option value="5" {{ $limit == 5 ? 'selected' : '' }}>5 sản phẩm</option>
                    <option value="10" {{ $limit == 10 ? 'selected' : '' }}>10 sản phẩm</option>
                    <option value="20" {{ $limit == 20 ? 'selected' : '' }}>20 sản phẩm</option>
                </select>
            </form>

            <div class="pagination-wrap m-0">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

</div>
@endsection