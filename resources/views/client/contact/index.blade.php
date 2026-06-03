@extends('client.layout.app')

@section('title', 'Liên hệ')

@section('content')
<div class="bg-[#f5f5f5] min-h-screen">
    <main class="max-w-[1400px] mx-auto px-4 sm:px-6 lg:px-8 py-7">
        <nav class="flex items-center gap-2 text-[12px] text-[#8d8d8d] mb-4">
            <a href="{{ url('/') }}" class="hover:text-black transition-colors">Trang chủ</a>
            <span>/</span>
            <span class="text-[#4f4f4f] font-medium">Liên hệ</span>
        </nav>

        <section class="rounded-2xl border border-[#e9e9e9] bg-[#f2f0ec] overflow-hidden">
            <div class="grid lg:grid-cols-[1.1fr_1fr] items-stretch">
                <div class="px-6 py-7 lg:px-8 lg:py-8">
                    <h1 class="text-[49px] leading-none font-bold text-[#141414]">Liên hệ với chúng tôi</h1>
                    <p class="mt-4 max-w-[640px] text-[14px] text-[#5e5e5e] leading-7">
                        Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn.
                        Đừng ngần ngại liên hệ với Fashion Store qua các kênh dưới đây.
                    </p>

                    <div class="mt-6 grid sm:grid-cols-3 gap-4 text-[#212121]">
                        <div class="flex items-start gap-3">
                            <i class="fa-solid fa-headset text-[18px] mt-1"></i>
                            <div>
                                <p class="text-[14px] font-semibold">Hỗ trợ nhanh chóng</p>
                                <p class="text-[12px] text-[#666] mt-1">Phản hồi trong 24h</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-regular fa-shield-heart text-[18px] mt-1"></i>
                            <div>
                                <p class="text-[14px] font-semibold">Thông tin bảo mật</p>
                                <p class="text-[12px] text-[#666] mt-1">Cam kết bảo vệ dữ liệu</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <i class="fa-regular fa-heart text-[18px] mt-1"></i>
                            <div>
                                <p class="text-[14px] font-semibold">Khách hàng là trung tâm</p>
                                <p class="text-[12px] text-[#666] mt-1">Trải nghiệm tốt nhất</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="relative hidden lg:block min-h-[250px]">
                    <div class="absolute inset-0 bg-[linear-gradient(120deg,#ece7de_0%,#f3eee5_45%,#efeae1_100%)]"></div>
                    <div class="absolute top-6 right-10 left-10 h-[3px] bg-[#8e8374] rounded-full"></div>
                    <div class="absolute top-8 right-10 left-10 flex items-end justify-between text-[#b5a692] text-7xl">
                        <span>◖</span><span>◗</span><span>◖</span><span>◗</span><span>◖</span><span>◗</span>
                    </div>
                    <div class="absolute bottom-4 right-5 text-[#8f9a7f] text-7xl">
                        <i class="fa-brands fa-pagelines"></i>
                    </div>
                </div>
            </div>
        </section>

        <section class="grid grid-cols-12 gap-4 mt-4">
            <aside class="col-span-12 xl:col-span-4 bg-white border border-[#e7e7e7] rounded-xl p-5">
                <h2 class="text-[28px] leading-none font-bold text-[#1f1f1f] mb-4">Thông tin liên hệ</h2>
                <div class="space-y-3">
                    <div class="flex gap-3">
                        <div class="w-11 h-11 rounded-lg bg-[#f3f3f3] border border-[#e8e8e8] flex items-center justify-center text-[#2b2b2b]">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <p class="text-[14px] font-semibold text-[#1e1e1e]">Địa chỉ</p>
                            <p class="text-[14px] text-[#5d5d5d] mt-1">123 Nguyễn Trãi, Q.1, TP. Hồ Chí Minh</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="w-11 h-11 rounded-lg bg-[#f3f3f3] border border-[#e8e8e8] flex items-center justify-center text-[#2b2b2b]">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div>
                            <p class="text-[14px] font-semibold text-[#1e1e1e]">Số điện thoại</p>
                            <p class="text-[14px] text-[#5d5d5d] mt-1">0123 456 789</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="w-11 h-11 rounded-lg bg-[#f3f3f3] border border-[#e8e8e8] flex items-center justify-center text-[#2b2b2b]">
                            <i class="fa-regular fa-envelope"></i>
                        </div>
                        <div>
                            <p class="text-[14px] font-semibold text-[#1e1e1e]">Email</p>
                            <p class="text-[14px] text-[#5d5d5d] mt-1">support@fashionstore.com</p>
                        </div>
                    </div>

                    <div class="flex gap-3">
                        <div class="w-11 h-11 rounded-lg bg-[#f3f3f3] border border-[#e8e8e8] flex items-center justify-center text-[#2b2b2b]">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div>
                            <p class="text-[14px] font-semibold text-[#1e1e1e]">Giờ làm việc</p>
                            <p class="text-[14px] text-[#5d5d5d] mt-1">8:00 - 22:00 (Tất cả các ngày trong tuần)</p>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <p class="text-[14px] font-semibold text-[#1f1f1f] mb-2">Kết nối với chúng tôi</p>
                    <div class="flex items-center gap-2">
                        <a href="#" class="w-8 h-8 rounded-md border border-[#e3e3e3] bg-[#fafafa] inline-flex items-center justify-center text-[#111]"><i class="fa-brands fa-facebook-f"></i></a>
                        <a href="#" class="w-8 h-8 rounded-md border border-[#e3e3e3] bg-[#fafafa] inline-flex items-center justify-center text-[#111]"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="w-8 h-8 rounded-md border border-[#e3e3e3] bg-[#fafafa] inline-flex items-center justify-center text-[#111]"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="#" class="w-8 h-8 rounded-md border border-[#e3e3e3] bg-[#fafafa] inline-flex items-center justify-center text-[#111]"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
            </aside>

            <section class="col-span-12 xl:col-span-8 bg-white border border-[#e7e7e7] rounded-xl p-5">
                <h2 class="text-[31px] leading-none font-bold text-[#1f1f1f]">Gửi tin nhắn cho chúng tôi</h2>
                <p class="text-[13px] text-[#666] mt-2 mb-4">Điền thông tin vào form bên dưới, chúng tôi sẽ phản hồi bạn sớm nhất có thể.</p>

                @if(session('success'))
                    <div class="mb-4 rounded-lg border border-green-200 bg-green-50 px-3 py-2 text-sm text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('client.contact.send') }}" method="POST" class="space-y-3">
                    @csrf
                    <div class="grid md:grid-cols-2 gap-3">
                        <div>
                            <label for="fullname" class="block text-[13px] font-medium text-[#222] mb-1">Họ và tên *</label>
                            <input id="fullname" name="fullname" type="text" value="{{ old('fullname') }}" placeholder="Nhập họ và tên của bạn" class="w-full h-10 rounded-md border border-[#e1e1e1] px-3 text-[13px] focus:border-black focus:ring-0">
                            @error('fullname') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="block text-[13px] font-medium text-[#222] mb-1">Email *</label>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" placeholder="Nhập email của bạn" class="w-full h-10 rounded-md border border-[#e1e1e1] px-3 text-[13px] focus:border-black focus:ring-0">
                            @error('email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="phone" class="block text-[13px] font-medium text-[#222] mb-1">Số điện thoại</label>
                        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" placeholder="Nhập số điện thoại" class="w-full h-10 rounded-md border border-[#e1e1e1] px-3 text-[13px] focus:border-black focus:ring-0">
                        @error('phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="subject" class="block text-[13px] font-medium text-[#222] mb-1">Chủ đề *</label>
                        <select id="subject" name="subject" class="w-full h-10 rounded-md border border-[#e1e1e1] px-3 text-[13px] text-[#575757] focus:border-black focus:ring-0">
                            <option value="">Chọn chủ đề</option>
                            <option value="Tư vấn sản phẩm" {{ old('subject') === 'Tư vấn sản phẩm' ? 'selected' : '' }}>Tư vấn sản phẩm</option>
                            <option value="Hỗ trợ đơn hàng" {{ old('subject') === 'Hỗ trợ đơn hàng' ? 'selected' : '' }}>Hỗ trợ đơn hàng</option>
                            <option value="Đổi trả và bảo hành" {{ old('subject') === 'Đổi trả và bảo hành' ? 'selected' : '' }}>Đổi trả và bảo hành</option>
                            <option value="Khác" {{ old('subject') === 'Khác' ? 'selected' : '' }}>Khác</option>
                        </select>
                        @error('subject') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="message" class="block text-[13px] font-medium text-[#222] mb-1">Nội dung tin nhắn *</label>
                        <textarea id="message" name="message" rows="4" placeholder="Nhập nội dung tin nhắn của bạn..." class="w-full rounded-md border border-[#e1e1e1] px-3 py-2 text-[13px] focus:border-black focus:ring-0">{{ old('message') }}</textarea>
                        @error('message') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="h-10 px-5 rounded-md bg-[#111] text-white text-[13px] font-semibold inline-flex items-center gap-2">
                        GỬI TIN NHẮN <i class="fa-regular fa-paper-plane"></i>
                    </button>
                </form>
            </section>
        </section>

        <section class="mt-5 bg-white border border-[#e8e8e8] rounded-xl grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#ededed]">
            <div class="px-5 py-4 flex items-center gap-3">
                <i class="fa-solid fa-truck-fast text-[20px] text-[#222]"></i>
                <div>
                    <p class="text-[14px] font-semibold text-[#202020]">Giao hàng miễn phí</p>
                    <p class="text-[13px] text-[#666]">Cho đơn hàng từ 500K</p>
                </div>
            </div>
            <div class="px-5 py-4 flex items-center gap-3">
                <i class="fa-solid fa-rotate-left text-[20px] text-[#222]"></i>
                <div>
                    <p class="text-[14px] font-semibold text-[#202020]">Đổi trả dễ dàng</p>
                    <p class="text-[13px] text-[#666]">Trong vòng 7 ngày</p>
                </div>
            </div>
            <div class="px-5 py-4 flex items-center gap-3">
                <i class="fa-regular fa-badge-check text-[20px] text-[#222]"></i>
                <div>
                    <p class="text-[14px] font-semibold text-[#202020]">Sản phẩm chính hãng</p>
                    <p class="text-[13px] text-[#666]">Cam kết 100% chính hãng</p>
                </div>
            </div>
            <div class="px-5 py-4 flex items-center gap-3">
                <i class="fa-solid fa-headset text-[20px] text-[#222]"></i>
                <div>
                    <p class="text-[14px] font-semibold text-[#202020]">Hỗ trợ 24/7</p>
                    <p class="text-[13px] text-[#666]">Luôn sẵn sàng hỗ trợ</p>
                </div>
            </div>
        </section>
    </main>
</div>
@endsection
