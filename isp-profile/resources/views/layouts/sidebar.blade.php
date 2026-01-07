<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark" style="width: 280px; min-height: 100vh;">
    <a href="/" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <span class="fs-4 fw-bold text-danger">ISP Admin</span>
    </a>
    <hr>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->is('admin/dashboard') ? 'active bg-danger' : 'text-white' }}">
                Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.orders') }}" class="nav-link {{ request()->is('admin/orders') ? 'active bg-danger' : 'text-white' }}">
                Daftar Pesanan
            </a>
        </li>
        <li>
            <a href="#" class="nav-link text-white">
                Manajemen Paket
            </a>
        </li>
    </ul>
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none">
            <strong>Administrator</strong>
        </a>
    </div>
</div>
