<aside class="main-sidebar sidebar-dark-primary elevation-2">
    <a href="{{ route('admin.dashboard') }}" class="brand-link logo-switch">
        <img src="/assets/img/logos/logo-xs.png" alt="Logo Small" class="brand-image-xl logo-xs">
        <img src="/assets/img/logos/logo-xl.png" alt="Logo Large" class="brand-image-xs logo-xl" style="height: 10rem;width: 10rem;">
    </a>
    <div class="sidebar os-theme-dark">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset(AuthPemilik()->getFoto()) }}" alt="User Image" class="img-circle elevation-2">
            </div>
            <div class="info">
                <a href="javascript:;" class="d-block">{{ AuthPemilik()->nama }}</a>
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
                    <a href="{{ route('pemilik.dashboard') }}" class="nav-link @active('pemilik/dashboard')">
                        <i class="nav-icon fa fa-solid fa-sharp fa-gauge-high" style="font-size: 1rem;"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-header text-secondary text-bold">Manajemen</li>
                <li class="nav-item">
                    <a href="{{ route('pemilik.laporan') }}" class="nav-link @active('pemilik/laporan')">
                        <i class="nav-icon fa fa-sharp fa-solid fa-chart-bar" style="font-size: 1rem;"></i>
                        <p>Laporan</p>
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
