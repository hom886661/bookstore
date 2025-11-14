<header class="bg-white shadow-sm p-3 mb-4 border-bottom">
    <div class="d-flex justify-content-between align-items-center">
        <h5 class="mb-0 text-muted">@yield('title', 'Admin Panel')</h5>
        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle"></i> Admin
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><a class="dropdown-item" href="#">Hồ sơ</a></li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li><a class="dropdown-item text-danger" href="#">Đăng xuất</a></li>
            </ul>
        </div>
    </div>
</header>