@php
    use Illuminate\Support\Str;

    $baseItemClass = 'group relative inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-black transition !no-underline';
    $normalClass = 'text-slate-800 hover:bg-orange-50 hover:!text-orange-600';
    $activeClass = '!text-orange-600 bg-orange-50';
@endphp

<nav class="bg-white shadow-sm">
    <div class="mx-auto max-w-7xl px-4">
        <ul class="flex items-center justify-center gap-4 py-3">
            {{-- MENU ĐỘNG --}}
            @foreach ($mainMenus ?? [] as $menu)
                @php
                    $name = Str::lower($menu->name);
                    $link = $menu->link ?? '#';
                    $cleanLink = trim($link, '/');

                    $isActive = false;

                    if ($link === '/' || $cleanLink === '') {
                        $isActive = request()->is('/');
                    } elseif ($cleanLink !== '#') {
                        $isActive = request()->is($cleanLink) || request()->is($cleanLink . '/*');
                    }

                    if ($menu->children && $menu->children->count() > 0) {
                        foreach ($menu->children as $child) {
                            $childLink = trim($child->link ?? '#', '/');

                            if ($childLink !== '' && $childLink !== '#') {
                                if (request()->is($childLink) || request()->is($childLink . '/*')) {
                                    $isActive = true;
                                    break;
                                }
                            }
                        }
                    }

                    $iconClass = 'fa-solid fa-circle-dot';

                    if (Str::contains($name, 'trang')) {
                        $iconClass = 'fa-solid fa-house';
                    } elseif (Str::contains($name, 'sản')) {
                        $iconClass = 'fa-solid fa-tag';
                    } elseif (Str::contains($name, 'bài')) {
                        $iconClass = 'fa-regular fa-newspaper';
                    } elseif (Str::contains($name, 'liên')) {
                        $iconClass = 'fa-solid fa-phone-volume';
                    } elseif (Str::contains($name, 'giới')) {
                        $iconClass = 'fa-solid fa-circle-info';
                    } elseif (Str::contains($name, 'khuyến') || Str::contains($name, 'sale')) {
                        $iconClass = 'fa-solid fa-fire';
                    }

                    $stateClass = $isActive ? $activeClass : $normalClass;
                    $menuUrl = $link === '#' ? '#' : url($link);
                @endphp

                <li class="shrink-0">
                    @if ($menu->children && $menu->children->count() > 0)
                        <div class="dropdown">
                            <div class="{{ $baseItemClass }} {{ $stateClass }} p-0">
                                <a href="{{ $menuUrl }}"
                                   class="inline-flex items-center gap-2 rounded-l-xl px-4 py-2.5 !no-underline {{ $isActive ? '!text-orange-600' : '!text-slate-800 hover:!text-orange-600' }}">
                                    <i class="{{ $iconClass }} text-base"></i>
                                    <span>{{ $menu->name }}</span>
                                </a>

                                <button
                                    type="button"
                                    data-bs-toggle="dropdown"
                                    aria-expanded="false"
                                    class="rounded-r-xl border-0 bg-transparent px-2 py-2.5 {{ $isActive ? 'text-orange-600' : 'text-slate-800 hover:text-orange-600' }}">
                                    <i class="fa-solid fa-chevron-down text-xs"></i>
                                </button>

                                @if($isActive)
                                    <span class="absolute bottom-0 left-4 right-4 h-0.5 rounded-full bg-orange-600"></span>
                                @endif
                            </div>

                            <div class="dropdown-menu mt-2 rounded-2xl border-0 p-2 shadow-2xl">
                                @foreach ($menu->children as $child)
                                    @php
                                        $childLink = trim($child->link ?? '#', '/');
                                        $childActive = $childLink !== '' && $childLink !== '#'
                                            ? request()->is($childLink) || request()->is($childLink . '/*')
                                            : false;
                                    @endphp

                                    <a class="dropdown-item rounded-xl px-4 py-2 text-sm font-semibold {{ $childActive ? 'text-orange-600 bg-orange-50' : '' }}"
                                       href="{{ url($child->link ?? '#') }}">
                                        {{ $child->name }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <a href="{{ $menuUrl }}"
                           class="{{ $baseItemClass }} {{ $stateClass }}">
                            <i class="{{ $iconClass }} text-base"></i>
                            <span>{{ $menu->name }}</span>

                            @if($isActive)
                                <span class="absolute bottom-0 left-4 right-4 h-0.5 rounded-full bg-orange-600"></span>
                            @endif
                        </a>
                    @endif
                </li>
            @endforeach

            {{-- DANH MỤC --}}
            @php
                $categoryActive = request()->is('san-pham/danh-muc/*');
                $categoryStateClass = $categoryActive ? $activeClass : $normalClass;
            @endphp

            <li class="shrink-0">
                <div class="dropdown relative js-nav-dropdown">
                    <button
                        type="button"
                        data-nav-toggle="category"
                        aria-expanded="false"
                        class="{{ $baseItemClass }} {{ $categoryStateClass }} dropdown-toggle border-0 bg-transparent">
                        <i class="fa-solid fa-table-cells-large text-base"></i>
                        <span>Danh mục</span>

                        @if($categoryActive)
                            <span class="absolute bottom-0 left-4 right-4 h-0.5 rounded-full bg-orange-600"></span>
                        @endif
                    </button>

                    <div data-nav-menu="category" class="dropdown-menu mt-2 hidden w-[420px] rounded-3xl border-0 p-4 shadow-2xl">
                        <h6 class="mb-3 text-xs font-black uppercase tracking-[0.24em] text-slate-400">
                            Danh mục sản phẩm
                        </h6>

                        @if(($categories ?? collect())->count() > 0)
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($categories as $item)
                                    <a class="rounded-2xl px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-orange-50 hover:!text-orange-600 !no-underline"
                                       href="{{ route('product.category', ['slug' => $item->slug]) }}">
                                        {{ $item->catename }}
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="mb-0 text-sm text-slate-500">
                                Chưa có danh mục.
                            </p>
                        @endif
                    </div>
                </div>
            </li>

            {{-- THƯƠNG HIỆU --}}
            @php
                $brandActive = request()->is('san-pham/thuong-hieu/*');
                $brandStateClass = $brandActive ? $activeClass : $normalClass;
            @endphp

            <li class="shrink-0">
                <div class="dropdown relative js-nav-dropdown">
                    <button
                        type="button"
                        data-nav-toggle="brand"
                        aria-expanded="false"
                        class="{{ $baseItemClass }} {{ $brandStateClass }} dropdown-toggle border-0 bg-transparent">
                        <i class="fa-solid fa-certificate text-base"></i>
                        <span>Thương hiệu</span>

                        @if($brandActive)
                            <span class="absolute bottom-0 left-4 right-4 h-0.5 rounded-full bg-orange-600"></span>
                        @endif
                    </button>

                    <div data-nav-menu="brand" class="dropdown-menu mt-2 hidden w-[420px] rounded-3xl border-0 p-4 shadow-2xl">
                        <h6 class="mb-3 text-xs font-black uppercase tracking-[0.24em] text-slate-400">
                            Thương hiệu
                        </h6>

                        @if(($brands ?? collect())->count() > 0)
                            <div class="grid grid-cols-2 gap-2">
                                @foreach($brands as $item)
                                    <a class="rounded-2xl px-3 py-2 text-sm font-semibold text-slate-700 transition hover:bg-orange-50 hover:!text-orange-600 !no-underline"
                                       href="{{ route('product.brand', ['slug' => $item->slug]) }}">
                                        {{ $item->brandname }}
                                    </a>
                                @endforeach
                            </div>
                        @else
                            <p class="mb-0 text-sm text-slate-500">
                                Chưa có thương hiệu.
                            </p>
                        @endif
                    </div>
                </div>
            </li>
        </ul>
    </div>
</nav>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const wrappers = document.querySelectorAll('.js-nav-dropdown');

    function closeAllMenus() {
        wrappers.forEach((wrapper) => {
            const menu = wrapper.querySelector('[data-nav-menu]');
            const toggle = wrapper.querySelector('[data-nav-toggle]');
            if (!menu || !toggle) return;
            menu.classList.add('hidden');
            menu.classList.remove('show');
            toggle.setAttribute('aria-expanded', 'false');
        });
    }

    wrappers.forEach((wrapper) => {
        const toggle = wrapper.querySelector('[data-nav-toggle]');
        const menu = wrapper.querySelector('[data-nav-menu]');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const isHidden = menu.classList.contains('hidden');
            closeAllMenus();

            if (isHidden) {
                menu.classList.remove('hidden');
                menu.classList.add('show');
                toggle.setAttribute('aria-expanded', 'true');
            }
        });
    });

    document.addEventListener('click', function (event) {
        if (!event.target.closest('.js-nav-dropdown')) {
            closeAllMenus();
        }
    });
});
</script>