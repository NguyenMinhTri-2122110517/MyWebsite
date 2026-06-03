@extends('admin.layouts.app')

@section('title', 'Thùng rác sản phẩm')

@section('content')
<div class="admin-page">

    <div class="page-header-card">
        <div>
            <h2>Thùng rác sản phẩm</h2>
            <p>Danh sách sản phẩm đã bị xóa tạm thời</p>
        </div>

        <div class="page-actions">
            <a href="{{ route('ad.product.index') }}" class="btn-soft-secondary">
                ← Quay lại danh sách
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
                <h5>Tìm kiếm sản phẩm đã xóa</h5>
                <span>Lọc nhanh sản phẩm trong thùng rác theo tên</span>
            </div>
        </div>

        <form method="GET" class="row g-3">
            <div class="col-md-10">
                <input type="text"
                       name="keyword"
                       class="form-control"
                       placeholder="Tìm tên sản phẩm"
                       value="{{ $keyword }}">
            </div>

            <div class="col-md-2">
                <button class="btn-soft-primary filter-btn">
                    Tìm kiếm
                </button>
            </div>
        </form>
    </div>

    <div class="modern-card">
        <div class="modern-card-header">
            <div>
                <h5>Sản phẩm trong thùng rác</h5>
                <span>Có thể khôi phục hoặc xóa vĩnh viễn sản phẩm</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table modern-table align-middle">
                <thead>
                    <tr>
                        <th>Mã</th>
                        <th>Tên sản phẩm</th>
                        <th>Ảnh</th>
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
                                    <form action="{{ route('ad.product.restore', ['id' => $product->id]) }}"
                                          method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" class="btn-action btn-restore">
                                            Khôi phục
                                        </button>
                                    </form>

                                    <form action="{{ route('ad.product.forceDelete', ['id' => $product->id]) }}"
                                          method="POST"
                                          onsubmit="return confirm('Xóa vĩnh viễn sản phẩm này?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-action btn-delete">
                                            Xóa vĩnh viễn
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-box">
                                    Không có sản phẩm nào trong thùng rác
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $products->links('pagination::bootstrap-5') }}
        </div>
    </div>

</div>
@endsection