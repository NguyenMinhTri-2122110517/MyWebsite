@extends('client.layout.app')

@section('title', 'Thương hiệu ' . $brand->brandname)

@section('content')
    <h3 class="mb-3">Thương hiệu: {{ $brand->brandname }}</h3>

    <div class="row">
        @forelse($products as $item)
            <div class="col-md-3 mb-4">
                <x-client.product :product="$item" />
            </div>
        @empty
            <p>Chưa có sản phẩm của thương hiệu này.</p>
        @endforelse
    </div>

    {{ $products->links('pagination::bootstrap-5') }}
@endsection