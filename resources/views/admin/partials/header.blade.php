<div class="admin-header">
    <div class="admin-header-left">
        <div>
            <h5 class="admin-page-title">Admin Dashboard</h5>
            <span class="admin-page-subtitle">Quản lý hệ thống bán hàng</span>
        </div>
    </div>

    <div class="admin-header-right">
        <div class="admin-user-box">
            <div class="admin-avatar">
                {{ strtoupper(substr(Auth::user()->fullname ?? 'A', 0, 1)) }}
            </div>

            <div class="admin-user-info">
                <span class="admin-user-name">
                    {{ Auth::user()->fullname ?? 'Admin' }}
                </span>
                <small>Quản trị viên</small>
            </div>
        </div>

        <form action="{{ route('ad.logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="btn-logout">
                Đăng xuất
            </button>
        </form>
    </div>
</div>