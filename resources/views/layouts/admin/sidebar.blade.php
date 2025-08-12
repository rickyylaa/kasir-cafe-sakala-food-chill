<aside class="main-sidebar sidebar-dark-primary elevation-2">
    <a href="{{ route('admin.dashboard') }}" class="brand-link logo-switch">
        <img src="/assets/img/logos/logo-xs.png" alt="Logo Small" class="brand-image-xl logo-xs">
        <img src="/assets/img/logos/logo-xl.png" alt="Logo Large" class="brand-image-xs logo-xl" style="height: 10rem;width: 10rem;">
    </a>
    <div class="sidebar os-theme-dark">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset(AuthAdmin()->getFoto()) }}" alt="User Image" class="img-circle elevation-2">
            </div>
            <div class="info">
                <a href="javascript:;" class="d-block">{{ AuthAdmin()->nama }}</a>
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
                    <a href="{{ route('admin.dashboard') }}" class="nav-link @active('admin/dashboard')">
                        <i class="nav-icon fa fa-solid fa-sharp fa-gauge-high" style="font-size: 1rem;"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-header text-secondary text-bold">Data</li>
                <li class="nav-item">
                    <a href="{{ route('admin.pemilik') }}" class="nav-link @active('admin/pemilik')">
                        <i class="nav-icon fa fa-sharp fa-solid fa-user-tie" style="font-size: 1rem;"></i>
                        <p>Pemilik</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('admin.kasir') }}" class="nav-link @active('admin/kasir')">
                        <i class="nav-icon fa fa-sharp fa-solid fa-cash-register" style="font-size: 1rem;"></i>
                        <p>Kasir</p>
                    </a>
                </li>
                <li class="nav-item @open('admin/kategori') || @open('admin/produk')">
                    <a href="#" class="nav-link @active('admin/kategori') || @active('admin/produk')">
                        <i class="nav-icon fa fa-sharp fa-solid fa-book" style="font-size: 1rem;"></i>
                        <p>
                            Menu
                            <i class="fa fa-sharp fa-solid fa-angle-left right" style="font-size: 1rem;"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('admin.kategori') }}" class="nav-link @active('admin/kategori')">
                                <i class="fa fa-sharp fa-solid fa-tags nav-icon" style="font-size: 0.8rem;"></i>
                                <p>Kategori</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('admin.produk') }}" class="nav-link @active('admin/produk')">
                                <i class="fa fa-sharp fa-solid fa-box nav-icon" style="font-size: 0.8rem;"></i>
                                <p>Produk</p>
                            </a>
                        </li>
                    </ul>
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
