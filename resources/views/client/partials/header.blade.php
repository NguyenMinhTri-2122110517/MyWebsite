<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

<header class="sticky top-0 z-50 bg-[#050816] shadow-xl shadow-slate-950/20">
    {{-- TOP HEADER --}}
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex min-h-[92px] items-center gap-6">
            {{-- LOGO --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-4 !no-underline">
                <div class="flex h-14 w-14 items-center justify-center rounded-2xl border border-amber-300/40 bg-white/5 shadow-lg">
                    <span class="font-serif text-3xl font-bold text-white">M</span>
                </div>

                <div>
                    <h1 class="mb-0 font-serif text-3xl font-bold leading-none text-white">
                        My Shop
                    </h1>
                    <p class="mb-0 mt-1 text-xs font-black uppercase tracking-[0.32em] text-amber-300">
                        Fashion Store
                    </p>
                </div>
            </a>

            {{-- SEARCH (Desktop) --}}
            <form action="{{ route('product.search') }}" method="GET" class="mx-auto hidden w-full max-w-xl items-center md:flex relative js-search-form" data-suggest-url="{{ route('search.suggest') }}">
                <div class="flex h-14 w-full overflow-hidden rounded-2xl border border-white/10 bg-white/10 shadow-inner backdrop-blur">
                    <div class="flex flex-1 items-center gap-3 px-5">
                        <i class="fa-solid fa-magnifying-glass text-sm text-slate-300"></i>
                        <input
                            type="text"
                            name="keyword"
                            placeholder="Tìm áo, quần, váy, phụ kiện..."
                            value="{{ request('keyword') }}"
                            autocomplete="off"
                            class="js-search-input h-full w-full border-0 bg-transparent text-sm font-semibold text-white placeholder:text-slate-400 focus:outline-none focus:ring-0"
                        >
                    </div>
                    <button type="submit" class="min-w-[120px] px-5 text-sm font-black text-slate-950 transition hover:brightness-105" style="background: linear-gradient(135deg, #fff0cf, #ffb36b);">
                        Tìm kiếm
                    </button>
                </div>
                <div class="js-search-suggest hidden absolute left-0 right-0 top-[calc(100%+10px)] z-[100] rounded-2xl border border-slate-200 bg-white p-2 shadow-2xl"></div>
            </form>

            {{-- ACTIONS (Desktop) --}}
            <div class="hidden shrink-0 items-center gap-3 lg:flex">
                {{-- CART --}}
                <a href="{{ route('cart.show') }}"
                   class="flex h-12 items-center gap-3 rounded-2xl border border-white/10 bg-white/10 px-5 text-sm font-bold text-white transition hover:bg-white/15 !no-underline">
                    <i class="fa-solid fa-bag-shopping"></i>
                    <span>Giỏ hàng</span>
                    <span id="cart-count" class="flex h-7 min-w-7 items-center justify-center rounded-full bg-orange-500 px-2 text-xs font-black text-white">
                        {{ count(session('cart', [])) }}
                    </span>
                </a>

                @auth
                    {{-- DROPDOWN QUẢN TRỊ --}}
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" @click.away="open = false"
                           class="flex h-12 items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-5 text-sm font-bold text-white transition hover:bg-white/15 focus:outline-none">
                            <i class="fa-regular fa-user"></i>
                            <span>{{ Auth::user()->fullname ?? Auth::user()->username }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200" :class="open ? 'rotate-180' : ''"></i>
                        </button>

                        {{-- Menu sổ xuống --}}
                        <div x-show="open" 
                             x-transition:enter="transition ease-out duration-100"
                             x-transition:enter-start="transform opacity-0 scale-95"
                             x-transition:enter-end="transform opacity-100 scale-100"
                             class="absolute right-0 mt-3 w-56 origin-top-right rounded-2xl bg-white p-2 shadow-2xl ring-1 ring-black ring-opacity-5 focus:outline-none z-[100]">
                            
                            <a href="{{ route('client.order.index') }}" class="flex items-center rounded-xl px-3 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 !no-underline transition">
                                <i class="fa-solid fa-box me-3 text-slate-400"></i>
                                Theo dõi đơn hàng
                            </a>

                            <div class="my-1 border-t border-slate-100"></div>

                            <form action="{{ route('client.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="flex w-full items-center rounded-xl px-3 py-2.5 text-sm font-bold text-red-600 hover:bg-red-50 transition text-left">
                                    <i class="fa-solid fa-right-from-bracket me-3"></i>
                                    Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('client.login') }}"
                       class="flex h-12 items-center gap-2 rounded-2xl border border-white/10 bg-white/5 px-5 text-sm font-bold text-white transition hover:bg-white/15 !no-underline">
                        <i class="fa-regular fa-user"></i>
                        Đăng nhập
                    </a>
                    <a href="{{ route('client.register') }}"
                       class="flex h-12 items-center rounded-2xl px-7 text-sm font-black text-white shadow-lg shadow-orange-500/20 transition hover:-translate-y-0.5 !no-underline"
                       style="background: linear-gradient(135deg, #ffb36b, #ff6a00);">
                        Đăng ký
                    </a>
                @endauth
            </div>

            {{-- MOBILE MENU BUTTON --}}
            <button class="ml-auto flex h-11 w-11 items-center justify-center rounded-xl bg-white/10 text-white lg:hidden"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#mobileHeaderMenu">
                <i class="fa-solid fa-bars text-xl"></i>
            </button>
        </div>

        {{-- MOBILE SEARCH --}}
        <form action="{{ route('product.search') }}" method="GET" class="mb-4 flex md:hidden relative js-search-form" data-suggest-url="{{ route('search.suggest') }}">
            <div class="flex h-12 w-full overflow-hidden rounded-2xl border border-white/10 bg-white/10">
                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm sản phẩm..."
                    value="{{ request('keyword') }}"
                    autocomplete="off"
                    class="js-search-input flex-1 border-0 bg-transparent px-4 text-sm font-semibold text-white placeholder:text-slate-400 focus:outline-none focus:ring-0"
                >
                <button type="submit" class="px-5 text-sm font-black text-slate-950" style="background: linear-gradient(135deg, #fff0cf, #ffb36b);">
                    Tìm
                </button>
            </div>
            <div class="js-search-suggest hidden absolute left-0 right-0 top-[calc(100%+8px)] z-[100] rounded-2xl border border-slate-200 bg-white p-2 shadow-2xl"></div>
        </form>

        {{-- MOBILE ACTIONS --}}
        <div id="mobileHeaderMenu" class="collapse lg:hidden">
            <div class="mb-4 grid gap-3">
                <a href="{{ route('cart.show') }}"
                   class="flex items-center justify-between rounded-2xl border border-white/10 bg-white/10 px-4 py-3 font-bold text-white !no-underline">
                    <span>Giỏ hàng</span>
                    <span class="flex h-7 min-w-7 items-center justify-center rounded-full bg-orange-500 px-2 text-sm text-white">
                        {{ count(session('cart', [])) }}
                    </span>
                </a>

                @auth
                    <a href="{{ route('client.order.index') }}"
                       class="rounded-2xl border border-white/10 bg-white/10 px-4 py-3 font-bold text-white !no-underline">
                        Theo dõi đơn hàng
                    </a>
                    <form action="{{ route('client.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full rounded-2xl border border-white/10 bg-white/10 px-4 py-3 text-left font-bold text-white">
                            Đăng xuất
                        </button>
                    </form>
                @else
                    <a href="{{ route('client.login') }}" class="rounded-2xl border border-white/10 bg-white/10 px-4 py-3 font-bold text-white !no-underline"> Đăng nhập </a>
                    <a href="{{ route('client.register') }}" class="rounded-2xl px-4 py-3 font-bold text-white !no-underline" style="background: linear-gradient(135deg, #ffb36b, #ff6a00);"> Đăng ký </a>
                @endauth
            </div>
        </div>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // Logic Search Suggetion (Giữ nguyên của bạn)
    const forms = document.querySelectorAll('.js-search-form');
    
    function renderItems(items) {
        return items.map((item) => `
            <a href="${item.url}" class="flex items-center justify-between gap-3 rounded-xl px-3 py-2 hover:bg-slate-50 !no-underline">
                <div class="min-w-0">
                    <p class="mb-0 truncate text-sm font-semibold text-slate-900">${item.title}</p>
                    <p class="mb-0 mt-1 text-xs font-medium ${item.type === 'product' ? 'text-red-600' : 'text-slate-500'}">${item.subtitle}</p>
                </div>
                <img src="${item.image}" alt="${item.title}" class="h-12 w-12 rounded-lg border border-slate-200 object-cover bg-slate-100 shrink-0">
            </a>
        `).join('');
    }

    forms.forEach((form) => {
        const input = form.querySelector('.js-search-input');
        const box = form.querySelector('.js-search-suggest');
        const suggestUrl = form.dataset.suggestUrl;
        let debounceTimer;

        if (!input || !box || !suggestUrl) return;

        input.addEventListener('input', function () {
            const keyword = input.value.trim();
            clearTimeout(debounceTimer);
            if (keyword.length < 2) {
                box.classList.add('hidden');
                return;
            }
            debounceTimer = setTimeout(() => {
                fetch(`${suggestUrl}?keyword=${encodeURIComponent(keyword)}`, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                })
                .then(res => res.json())
                .then(data => {
                    let html = '';
                    if (data.products?.length) {
                        html += '<p class="mb-1 px-3 pt-1 text-[11px] font-black uppercase tracking-[0.18em] text-slate-400">Sản phẩm</p>';
                        html += renderItems(data.products);
                    }
                    if (data.posts?.length) {
                        html += '<p class="mb-1 mt-2 px-3 pt-1 text-[11px] font-black uppercase tracking-[0.18em] text-slate-400">Bài viết</p>';
                        html += renderItems(data.posts);
                    }
                    box.innerHTML = html || '<p class="mb-0 px-3 py-2 text-sm text-slate-500">Không có gợi ý.</p>';
                    box.classList.remove('hidden');
                });
            }, 250);
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest('.js-search-form')) {
            document.querySelectorAll('.js-search-suggest').forEach(b => b.classList.add('hidden'));
        }
    });
});
</script>