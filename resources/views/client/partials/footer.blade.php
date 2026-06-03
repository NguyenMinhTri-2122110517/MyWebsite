<footer class="bg-[#030712] text-white">
    <div class="mx-auto max-w-[1280px] px-6 py-6">

        <!-- TOP COMPACT -->
        <div class="flex flex-col gap-5 border-b border-white/10 pb-5 lg:flex-row lg:items-center lg:justify-between">

            <!-- BRAND -->
            <div class="flex items-center gap-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl border border-white/20 bg-white/5">
                    <span class="font-serif text-2xl font-bold text-white">M</span>
                </div>

                <div>
                    <h2 class="font-serif text-2xl font-bold leading-none text-white">
                        My Shop
                    </h2>
                    <p class="mt-1 text-[10px] font-semibold tracking-[0.28em] text-amber-300">
                        FASHION STORE
                    </p>
                </div>

                <p class="hidden max-w-[330px] border-l border-white/10 pl-5 text-sm leading-6 text-slate-400 lg:block">
                    Thời trang hiện đại, thanh lịch và cá tính dành cho bạn.
                </p>
            </div>

            <!-- NEWSLETTER -->
            <form action="#" method="POST" class="flex w-full flex-col gap-2 sm:flex-row lg:w-auto">
                @csrf

                <input
                    type="email"
                    name="email"
                    placeholder="Nhập email của bạn..."
                    class="h-10 w-full rounded-full border border-white/15 bg-white/5 px-4 text-sm text-white placeholder:text-slate-400 outline-none transition focus:border-orange-400 sm:w-[270px]">

                <button
                    type="submit"
                    class="h-10 rounded-full bg-gradient-to-r from-orange-400 to-orange-600 px-7 text-sm font-semibold text-white transition hover:from-orange-500 hover:to-orange-700">
                    Đăng ký
                </button>
            </form>
        </div>

        <!-- MIDDLE COMPACT LINKS -->
        <div class="grid grid-cols-2 gap-6 border-b border-white/10 py-5 md:grid-cols-4 lg:grid-cols-5">

            <!-- SUPPORT -->
            <div>
                <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-white">
                    Hỗ trợ
                </h3>

                <ul class="space-y-2">
                    <li>
                        <a href="#" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Hướng dẫn mua hàng
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Thanh toán
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Vận chuyển
                        </a>
                    </li>
                    <li>
                        <a href="#" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Đổi trả
                        </a>
                    </li>
                </ul>
            </div>

            <!-- CATEGORY -->
            <div>
                <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-white">
                    Danh mục
                </h3>

                <ul class="space-y-2">
                    <li>
                        <a href="/san-pham?category=thoi-trang-nam" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Thời trang nam
                        </a>
                    </li>
                    <li>
                        <a href="/san-pham?category=thoi-trang-nu" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Thời trang nữ
                        </a>
                    </li>
                    <li>
                        <a href="/san-pham?category=giay-dep" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Giày dép
                        </a>
                    </li>
                    <li>
                        <a href="/san-pham?category=phu-kien" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Phụ kiện
                        </a>
                    </li>
                </ul>
            </div>

            <!-- POLICY -->
            <div>
                <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-white">
                    Chính sách
                </h3>

                <ul class="space-y-2">
                    <li>
                        <a href="/gioi-thieu" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Giới thiệu
                        </a>
                    </li>
                    <li>
                        <a href="/chinh-sach-doi-tra" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Chính sách đổi trả
                        </a>
                    </li>
                    <li>
                        <a href="/chinh-sach-van-chuyen" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Chính sách vận chuyển
                        </a>
                    </li>
                    <li>
                        <a href="/chinh-sach-bao-mat" class="text-sm text-slate-400 no-underline transition hover:text-orange-400">
                            Chính sách bảo mật
                        </a>
                    </li>
                </ul>
            </div>

            <!-- CONTACT -->
            <div class="md:col-span-1 lg:col-span-2">
                <h3 class="mb-3 text-sm font-semibold uppercase tracking-wide text-white">
                    Liên hệ
                </h3>

                <div class="grid gap-2 text-sm text-slate-400 lg:grid-cols-2">
                    <p class="flex gap-2">
                        <i class="fa-solid fa-location-dot mt-1 text-orange-400"></i>
                        <span>123 Lạch Tray, Ngô Quyền, Hải Phòng</span>
                    </p>

                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-phone text-orange-400"></i>
                        <a href="tel:0123456789" class="text-slate-400 no-underline transition hover:text-orange-400">
                            0123 456 789
                        </a>
                    </p>

                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-envelope text-orange-400"></i>
                        <a href="mailto:contact@myshop.com" class="text-slate-400 no-underline transition hover:text-orange-400">
                            contact@myshop.com
                        </a>
                    </p>

                    <p class="flex items-center gap-2">
                        <i class="fa-solid fa-clock text-orange-400"></i>
                        <span>08:00 - 21:00</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- BOTTOM COMPACT -->
        <div class="flex flex-col gap-4 pt-5 lg:flex-row lg:items-center lg:justify-between">

            <!-- SOCIAL -->
            <div class="flex items-center gap-2">
                <a href="#" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-xs text-white no-underline transition hover:bg-blue-500">
                    <i class="fa-brands fa-facebook-f"></i>
                </a>
                <a href="#"
                    class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-xs text-white no-underline transition hover:bg-gradient-to-tr hover:from-yellow-400 hover:via-pink-500 hover:to-purple-600">
                    <i class="fa-brands fa-instagram"></i>
                </a>
                <a href="#" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-xs text-white no-underline transition hover:bg-black">
                    <i class="fa-brands fa-tiktok"></i>
                </a>
                <a href="#" class="flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-xs text-white no-underline transition hover:bg-red-500">
                    <i class="fa-brands fa-youtube"></i>
                </a>
            </div>

            <!-- PAYMENT -->
            <div class="flex flex-wrap items-center gap-2">
                <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">
                    VISA
                </span>
                <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">
                    MasterCard
                </span>
                <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-pink-400">
                    MoMo
                </span>
                <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-blue-400">
                    ZaloPay
                </span>
                <span class="rounded-full bg-white/10 px-3 py-1.5 text-xs font-semibold text-white">
                    Banking
                </span>
            </div>

            <!-- COPYRIGHT -->
            <div class="text-sm text-slate-500">
                © 2026 My Shop. All rights reserved.
            </div>
        </div>
    </div>
</footer>