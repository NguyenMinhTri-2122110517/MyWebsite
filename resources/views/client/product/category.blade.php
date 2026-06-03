@extends('client.layout.app')

@section('title', 'Danh mục ' . $category->catename)

@section('content')
    <h3 class="mb-3">Danh mục: {{ $category->catename }}</h3>

    <div class="row">
        @forelse($products as $item)
            <div class="col-md-3 mb-4">
                <x-client.product :product="$item" />
            </div>
        @empty
            <p>Chưa có sản phẩm trong danh mục này.</p>
        @endforelse
    </div>

    {{ $products->links('pagination::bootstrap-5') }}
@endsection