<div class="sidebar text-white p-3">
    <h4 class="text-center mb-4 text-warning">
        <i class="bi bi-book"></i> BookShop Cũ
    </h4>
    <nav class="nav flex-column">
        <a class="nav-link active" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        {{-- <a class="nav-link" href="{{ route('admin.books.index') }}">
            <i class="bi bi-book-half"></i> Quản lý Sách
        </a>
        <a class="nav-link" href="{{ route('admin.categories.index') }}">
            <i class="bi bi-tags"></i> Thể loại
        </a>
        <a class="nav-link" href="{{ route('admin.orders.index') }}">
            <i class="bi bi-cart-check"></i> Đơn hàng
        </a> --}}
        <a class="nav-link" href="{{ route('admin.users.index') }}">
            <i class="bi bi-people"></i> Người dùng
        </a>
    </nav>
</div>