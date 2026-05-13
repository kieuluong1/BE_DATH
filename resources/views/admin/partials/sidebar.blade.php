<aside class="sidebar">
    <div class="sidebar-logo">
        <div class="logo-icon"><i class="fa-solid fa-house-chimney"></i></div>
        <div>
            <div class="logo-text">DZ Homestay</div>
            <div class="logo-sub">Admin Panel</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-title"><span>Menu chính</span></div>

        <a href="/admin/phongs" class="nav-link {{ Request::is('admin/phongs') ? 'active' : '' }}">
            <i class="fa-solid fa-bed"></i>
            <span>Quản lý phòng</span>
        </a>

        <a href="/admin/phongs/create" class="nav-link {{ Request::is('admin/phongs/create') ? 'active' : '' }}">
            <i class="fa-solid fa-plus-circle"></i>
            <span>Thêm phòng mới</span>
        </a>

        <a href="/admin/bookings" class="nav-link {{ Request::is('admin/bookings') ? 'active' : '' }}">
            <i class="fa-solid fa-calendar-check"></i>
            <span>Quản lý đặt phòng</span>
        </a>

        <a href="/admin/reviews" class="nav-link {{ Request::is('admin/reviews') ? 'active' : '' }}">
            <i class="fa-solid fa-star"></i>
            <span>Quản lý đánh giá</span>
        </a>

        <a href="/admin/users" class="nav-link {{ Request::is('admin/users') ? 'active' : '' }}">
            <i class="fa-solid fa-users"></i>
            <span>Quản lý người dùng</span>
        </a>

        <div class="nav-section-title" style="margin-top:8px"><span>Hệ thống</span></div>
    </nav>

    <div class="sidebar-footer">
        @if(session('admin_id'))
        <div class="admin-card">
            <div class="admin-avatar">{{ mb_substr(session('admin_name', 'A'), 0, 1) }}</div>
            <div>
                <div class="admin-name">{{ session('admin_name') }}</div>
                <div class="admin-role">Quản trị viên</div>
            </div>
        </div>
        <a href="/admin/logout" class="btn-logout">
            <i class="fa-solid fa-right-from-bracket"></i>
            <span>Đăng xuất</span>
        </a>
        @endif
    </div>
</aside>
