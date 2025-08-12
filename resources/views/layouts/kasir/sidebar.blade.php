<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('admin.dashboard') }}" class="brand-link logo-switch">
        <img src="/assets/img/logos/logo-xs.png" alt="Logo Small" class="brand-image-xl logo-xs">
        <img src="/assets/img/logos/logo-xl.png" alt="Logo Large" class="brand-image-xs logo-xl" style="height: 10rem;width: 10rem;">
    </a>
    <div class="sidebar os-theme-dark">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset(AuthKasir()->getFoto()) }}" alt="User Image" class="img-circle elevation-2">
            </div>
            <div class="info">
                <a href="javascript:;" class="d-block">{{ AuthKasir()->nama }}</a>
            </div>
        </div>
        <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input type="search" class="form-control form-control-sidebar" placeholder="Cari..." aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar">
                        <i class="fa fa-sharp fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </div>
        </div>
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item">
                    <a href="{{ route('kasir.dashboard') }}" class="nav-link @active('kasir/dashboard')">
                        <i class="nav-icon fa fa-solid fa-sharp fa-gauge-high" style="font-size: 1rem;"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('kasir.menu') }}" class="nav-link @active('kasir/menu')">
                        <i class="nav-icon fa fa-solid fa-sharp fa-book" style="font-size: 1rem;"></i>
                        <p>Menu</p>
                    </a>
                </li>
                <li class="nav-header text-secondary text-bold">Manajemen</li>
                <li class="nav-item">
                    <a href="{{ route('kasir.pesanan') }}" class="nav-link @active('kasir/pesanan')">
                        <i class="nav-icon fa fa-sharp fa-solid fa-chart-bar" style="font-size: 1rem;"></i>
                        <p>Pesanan</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('kasir.riwayat') }}" class="nav-link @active('kasir/riwayat/pesanan')">
                        <i class="nav-icon fa fa-sharp fa-solid fa-history" style="font-size: 1rem;"></i>
                        <p>Riwayat</p>
                    </a>
                </li>
                <li class="nav-header text-secondary text-bold">Lainnya</li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" id="logout-form" style="display: none;">
                        @csrf
                    </form>
                    <a href="javascript:;" class="nav-link" onclick="document.getElementById('logout-form').submit();">
                        <i class="nav-icon fa fa-solid fa-sharp fa-sign-out-alt" style="font-size: 1rem;"></i>
                        <p>Logout</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
