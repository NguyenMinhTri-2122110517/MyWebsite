<div class="admin-sidebar">
    <div class="sidebar-brand">
        <div class="sidebar-logo">A</div>
        <div>
            <div class="sidebar-title">ADMIN</div>
            <span class="sidebar-subtitle">Management Panel</span>
        </div>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="{{ route('ad.dashboard') }}" class="{{ request()->routeIs('ad.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">🏠</span>
                <span>Dashboard</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.menu.index') }}" class="{{ request()->routeIs('ad.menu.*') ? 'active' : '' }}">
                <span class="menu-icon">🧭</span>
                <span>Menu</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.banner.index') }}" class="{{ request()->routeIs('ad.banner.*') ? 'active' : '' }}">
                <span class="menu-icon">🖼️</span>
                <span>Banner</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.product.index') }}" class="{{ request()->routeIs('ad.product.*') ? 'active' : '' }}">
                <span class="menu-icon">🛍️</span>
                <span>Sản phẩm</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.cate.index') }}" class="{{ request()->routeIs('ad.cate.*') ? 'active' : '' }}">
                <span class="menu-icon">📂</span>
                <span>Loại sản phẩm</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.brand.index') }}" class="{{ request()->routeIs('ad.brand.*') ? 'active' : '' }}">
                <span class="menu-icon">🏷️</span>
                <span>Thương hiệu</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.user.index') }}" class="{{ request()->routeIs('ad.user.*') ? 'active' : '' }}">
                <span class="menu-icon">👤</span>
                <span>Người dùng</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.topic.index') }}" class="{{ request()->routeIs('ad.topic.*') ? 'active' : '' }}">
                <span class="menu-icon">📌</span>
                <span>Chủ đề bài viết</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.post.index') }}" class="{{ request()->routeIs('ad.post.*') ? 'active' : '' }}">
                <span class="menu-icon">📝</span>
                <span>Bài viết</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.order.index') }}" class="{{ request()->routeIs('ad.order.*') ? 'active' : '' }}">
                <span class="menu-icon">📦</span>
                <span>Đơn hàng</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.orderitem.index') }}" class="{{ request()->routeIs('ad.orderitem.*') ? 'active' : '' }}">
                <span class="menu-icon">📋</span>
                <span>Chi tiết đơn hàng</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.customer.index') }}" class="{{ request()->routeIs('ad.customer.*') ? 'active' : '' }}">
                <span class="menu-icon">🤝</span>
                <span>Khách hàng</span>
            </a>
        </li>

        <li>
            <a href="{{ route('ad.change-password') }}" class="{{ request()->routeIs('ad.change-password') ? 'active' : '' }}">
                <span class="menu-icon">🔐</span>
                <span>Đổi mật khẩu</span>
            </a>
        </li>
    </ul>
</div>