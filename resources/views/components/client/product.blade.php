@php
    $hasDiscount = isset($product->discount_percent) && $product->discount_percent > 0;
@endphp

<div class="group relative overflow-hidden bg-white">
    {{-- Image --}}
    <div class="relative overflow-hidden rounded-[22px] bg-slate-100">
        @if($hasDiscount)
            <span class="absolute left-3 top-3 z-20 rounded-full bg-black px-3 py-1 text-xs font-semibold text-white">
                -{{ $product->discount_percent }}%
            </span>
        @endif

        <a href="{{ route('product.show', ['slug' => $product->slug]) }}" class="block !no-underline">
            <img src="{{ asset('storage/products/' . $product->image) }}"
                 alt="{{ $product->proname }}"
                 class="aspect-[3/4] w-full object-cover transition duration-700 group-hover:scale-105">
        </a>

        {{-- Hover overlay --}}
        <div class="absolute inset-0 bg-black/0 transition duration-300 group-hover:bg-black/10"></div>

        {{-- Hover actions --}}
        <div class="absolute inset-x-4 bottom-4 translate-y-4 opacity-0 transition-all duration-300 group-hover:translate-y-0 group-hover:opacity-100">
            <div class="grid grid-cols-[1fr_44px] gap-2">
                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="m-0 form-add-cart">
                    @csrf
                    <button type="submit"
                            class="inline-flex h-11 w-full items-center justify-center gap-2 rounded-full bg-white text-sm font-bold text-slate-950 shadow-lg transition hover:bg-slate-950 hover:text-white">
                        <i class="fa-solid fa-cart-plus text-xs"></i>
                        Thêm giỏ
                    </button>
                </form>

                <a href="{{ route('product.show', ['slug' => $product->slug]) }}"
                   class="flex h-11 w-11 items-center justify-center rounded-full bg-white text-slate-950 shadow-lg transition hover:bg-slate-950 hover:text-white !no-underline">
                    <i class="fa-regular fa-eye"></i>
                </a>
            </div>
        </div>
    </div>

    {{-- Content --}}
    <div class="pt-4">
        <div class="mb-2 flex items-center justify-between gap-3">
            <span class="text-xs font-bold uppercase tracking-[0.18em] text-slate-400">
                Fashion
            </span>

            @if($hasDiscount)
                <span class="text-xs font-bold text-rose-600">
                    Sale
                </span>
            @else
                <span class="text-xs font-bold text-slate-400">
                    New
                </span>
            @endif
        </div>

        <h3 class="mb-2 text-base font-bold leading-6 text-slate-950">
            <a href="{{ route('product.show', ['slug' => $product->slug]) }}"
               class="line-clamp-2 block !text-slate-950 !no-underline transition hover:!text-slate-600">
                {{ $product->proname }}
            </a>
        </h3>

        <div class="flex flex-wrap items-center gap-2">
            <span class="text-lg font-black text-slate-950">
                {{ number_format($product->final_price, 0, ',', '.') }} đ
            </span>

            @if($hasDiscount)
                <span class="text-sm font-medium text-slate-400 line-through">
                    {{ number_format($product->price, 0, ',', '.') }} đ
                </span>
            @endif
        </div>
    </div>
</div>